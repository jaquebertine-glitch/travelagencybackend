<?php

namespace App\Filament\Resources\Activities\Tables;

use App\Enums\ActivityType;
use App\Models\Activity;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class ActivitiesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query
                ->with('categories')
                ->withCount('bookings'))
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->striped()
            ->paginated([10, 25, 50])
            ->persistFiltersInSession()
            ->recordClasses(fn (Activity $record) => $record->trashed() ? 'opacity-60' : null)
            ->emptyStateHeading('Aucune activité')
            ->emptyStateDescription('Créez votre première activité pour la voir apparaître ici.')
            ->columns([
                ImageColumn::make('image')
                    ->label('')
                    ->square()
                    ->size(56),

                TextColumn::make('name.fr')
                    ->label('Nom')
                    ->searchable(['name->fr', 'name->en'])
                    ->description(fn (Activity $record) => $record->place['fr'] ?? null)
                    ->weight('medium')
                    ->wrap(),

                // Libellé, couleur et icône viennent de l'enum (HasLabel, HasColor, HasIcon)
                TextColumn::make('type')
                    ->label('Type')
                    ->badge(),

                TextColumn::make('categories_list')
                    ->label('Catégories')
                    ->state(fn (Activity $record) => $record->categories
                        ->map(fn ($c) => $c->label['fr'] ?? $c->slug)
                        ->all())
                    ->badge()
                    ->color('gray')
                    ->toggleable(),

                // Circuit : nombre de jours. Excursion : demi-journée / journée.
                TextColumn::make('duration')
                    ->label('Durée')
                    ->badge()
                    ->color('info')
                    ->state(fn (Activity $record) => $record->type === ActivityType::Circuit
                        ? ($record->days ? $record->days.' j' : null)
                        : match ($record->duration) {
                            'half' => 'Demi-journée',
                            'full' => 'Journée',
                            default => $record->duration,
                        })
                    ->placeholder('—')
                    ->toggleable(),

                TextColumn::make('kind')
                    ->label('Genre')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('days')
                    ->label('Jours')
                    ->numeric()
                    ->suffix(' j')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('price')
                    ->label('Prix')
                    ->money('EUR', locale: 'fr')
                    ->sortable(),

                TextColumn::make('private_price')
                    ->label('Prix privé')
                    ->money('EUR', locale: 'fr')
                    ->placeholder('—')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('bookings_count')
                    ->label('Réservations')
                    ->badge()
                    ->color('success')
                    ->sortable()
                    ->toggleable(),

                ToggleColumn::make('is_active')
                    ->label('Actif')
                    ->afterStateUpdated(fn () => Notification::make()
                        ->title('Statut mis à jour')
                        ->success()
                        ->send()),

                TextColumn::make('slug')
                    ->searchable()
                    ->copyable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('sort_order')
                    ->label('Ordre')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('created_at')
                    ->label('Créée le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label('Modifiée le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('deleted_at')
                    ->label('Supprimée le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label('Type')
                    ->options(ActivityType::class),

                SelectFilter::make('categories')
                    ->label('Catégorie')
                    ->relationship('categories', 'slug')
                    ->multiple()
                    ->preload(),

                TernaryFilter::make('is_active')
                    ->label('Statut')
                    ->trueLabel('Actives')
                    ->falseLabel('Inactives')
                    ->placeholder('Toutes'),

                TernaryFilter::make('has_private_price')
                    ->label('Option privée')
                    ->trueLabel('Avec prix privé')
                    ->falseLabel('Sans prix privé')
                    ->placeholder('Toutes')
                    ->queries(
                        true: fn (Builder $query) => $query->whereNotNull('private_price'),
                        false: fn (Builder $query) => $query->whereNull('private_price'),
                        blank: fn (Builder $query) => $query,
                    ),

                TrashedFilter::make(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make()
                    ->successNotificationTitle('Activité modifiée avec succès'),

                ActionGroup::make([
                    DeleteAction::make()
                        ->successNotificationTitle('Activité supprimée'),
                    RestoreAction::make()
                        ->successNotificationTitle('Activité restaurée'),
                    ForceDeleteAction::make()
                        ->successNotificationTitle('Activité supprimée définitivement')
                        ->before(function (ForceDeleteAction $action, Activity $record) {
                            if ($record->bookings()->exists()) {
                                Notification::make()
                                    ->title('Suppression définitive impossible')
                                    ->body('Cette activité a des réservations associées.')
                                    ->danger()
                                    ->send();

                                $action->cancel();
                            }
                        }),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('activate')
                        ->label('Activer')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(function (Collection $records) {
                            $records->each->update(['is_active' => true]);

                            Notification::make()
                                ->title($records->count().' activité(s) activée(s)')
                                ->success()
                                ->send();
                        })
                        ->deselectRecordsAfterCompletion(),

                    BulkAction::make('deactivate')
                        ->label('Désactiver')
                        ->icon('heroicon-o-x-circle')
                        ->color('warning')
                        ->requiresConfirmation()
                        ->action(function (Collection $records) {
                            $records->each->update(['is_active' => false]);

                            Notification::make()
                                ->title($records->count().' activité(s) désactivée(s)')
                                ->success()
                                ->send();
                        })
                        ->deselectRecordsAfterCompletion(),

                    DeleteBulkAction::make()
                        ->successNotificationTitle('Activités supprimées'),
                    RestoreBulkAction::make()
                        ->successNotificationTitle('Activités restaurées'),
                    ForceDeleteBulkAction::make()
                        ->successNotificationTitle('Activités supprimées définitivement')
                        ->before(function (ForceDeleteBulkAction $action, Collection $records) {
                            $blocked = $records->filter(fn (Activity $a) => $a->bookings()->exists());

                            if ($blocked->isNotEmpty()) {
                                Notification::make()
                                    ->title('Suppression définitive impossible')
                                    ->body('Activités avec réservations : '
                                        .$blocked->map(fn (Activity $a) => $a->name['fr'] ?? $a->slug)->join(', '))
                                    ->danger()
                                    ->send();

                                $action->cancel();
                            }
                        }),
                ]),
            ]);
    }
}
