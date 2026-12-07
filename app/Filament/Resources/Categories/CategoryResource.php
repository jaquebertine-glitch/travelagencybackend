<?php

namespace App\Filament\Resources\Categories;

use App\Filament\Resources\Categories\Pages\ManageCategories;
use App\Models\Category;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'slug';

    protected static ?string $modelLabel = 'catégorie';

    protected static ?string $pluralModelLabel = 'catégories';

    protected static ?int $navigationSort = 10;

    /**
     * Étapes du wizard, partagées entre form() et les actions (create/edit).
     *
     * @return array<Step>
     */
    public static function getSteps(): array
    {
        return [
            Step::make('Libellés')
                ->description('Nom affiché selon la langue')
                ->icon(Heroicon::OutlinedLanguage)
                ->columns(2)
                ->schema([
                    TextInput::make('label.fr')
                        ->label('Libellé (FR)')
                        ->required()
                        ->maxLength(120)
                        ->live(onBlur: true)
                        ->afterStateUpdated(function (Set $set, ?string $state, string $operation) {
                            // Slug généré uniquement à la création
                            if ($operation === 'create') {
                                $set('slug', Str::slug($state ?? ''));
                            }
                        }),
                    TextInput::make('label.en')
                        ->label('Libellé (EN)')
                        ->required()
                        ->maxLength(120),
                ]),

            Step::make('Paramètres')
                ->description('Identifiant et position')
                ->icon(Heroicon::OutlinedCog6Tooth)
                ->columns(2)
                ->schema([
                    TextInput::make('slug')
                        ->label('Slug')
                        ->required()
                        ->maxLength(120)
                        ->alphaDash()
                        ->unique(ignoreRecord: true)
                        ->helperText('Identifiant technique : évitez de le modifier une fois utilisé.'),
                    TextInput::make('sort_order')
                        ->label('Ordre')
                        ->required()
                        ->integer()
                        ->minValue(0)
                        ->default(0),
                ]),
        ];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Wizard::make(static::getSteps())
                    ->skippable(fn (string $operation) => $operation === 'edit'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('slug')
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                TextColumn::make('label.fr')
                    ->label('Libellé (FR)')
                    ->searchable(['label->fr'])
                    ->weight('medium'),
                TextColumn::make('label.en')
                    ->label('Libellé (EN)')
                    ->searchable(['label->en'])
                    ->toggleable(),
                TextColumn::make('slug')
                    ->badge()
                    ->color('gray')
                    ->copyable()
                    ->searchable(),
                TextColumn::make('activities_count')
                    ->label('Activités')
                    ->counts('activities')
                    ->badge()
                    ->sortable(),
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
            ])
            ->recordActions([
                EditAction::make()
                    ->steps(static::getSteps())
                    ->successNotificationTitle('Catégorie modifiée avec succès'),

                DeleteAction::make()
                    ->successNotificationTitle('Catégorie supprimée')
                    ->before(function (DeleteAction $action, Category $record) {
                        if ($record->activities()->exists()) {
                            Notification::make()
                                ->title('Suppression impossible')
                                ->body('Cette catégorie est liée à des activités.')
                                ->danger()
                                ->send();

                            $action->cancel();
                        }
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->successNotificationTitle('Catégories supprimées')
                        ->before(function (DeleteBulkAction $action, Collection $records) {
                            $blocked = $records->filter(fn (Category $c) => $c->activities()->exists());

                            if ($blocked->isNotEmpty()) {
                                Notification::make()
                                    ->title('Suppression impossible')
                                    ->body(
                                        'Catégories liées à des activités : '
                                        . $blocked->map(fn (Category $c) => $c->label['fr'] ?? $c->slug)->join(', ')
                                    )
                                    ->danger()
                                    ->send();

                                $action->cancel();
                            }
                        }),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageCategories::route('/'),
        ];
    }
}
