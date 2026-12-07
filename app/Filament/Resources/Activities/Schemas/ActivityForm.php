<?php

namespace App\Filament\Resources\Activities\Schemas;

use App\Enums\ActivityType;
use App\Models\Category;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

class ActivityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Wizard::make(static::getSteps())
                    ->columnSpanFull()
                    ->skippable(fn (string $operation) => $operation !== 'create')
                    ->submitAction(new HtmlString(Blade::render(<<<'BLADE'
                        <x-filament::button type="submit" size="sm">
                            Enregistrer
                        </x-filament::button>
                    BLADE))),
            ]);
    }

    /**
     * @return array<Step>
     */
    public static function getSteps(): array
    {
        return [
            // ───────────── 1. Général ─────────────
            Step::make('Général')
                ->description('Type, nom et classement')
                ->icon(Heroicon::OutlinedInformationCircle)
                ->columns(2)
                ->schema([
                    Select::make('type')
                        ->label('Type')
                        ->options(ActivityType::class)
                        ->required()
                        ->live()
                        ->native(false),

                    Select::make('kind')
                        ->label('Genre')
                        ->options([
                            'terre' => 'Terre',
                            'mer' => 'Mer',
                        ])
                        ->native(false)
                        ->visible(fn (Get $get) => ! static::isCircuit($get)),

                    ...static::translated('name', 'Nom', required: true),

                    TextInput::make('slug')
                        ->label('Slug')
                        ->required()
                        ->maxLength(120)
                        ->alphaDash()
                        ->unique(ignoreRecord: true)
                        ->helperText('Identifiant technique utilisé dans les URLs.')
                        ->suffixAction(
                            Action::make('generateSlug')
                                ->icon(Heroicon::OutlinedSparkles)
                                ->tooltip('Générer depuis le nom FR')
                                ->action(fn (Get $get, Set $set) => $set('slug', Str::slug($get('name.fr') ?? '')))
                        ),

                    Select::make('categories')
                        ->label('Catégories')
                        ->relationship('categories', 'slug')
                        ->getOptionLabelFromRecordUsing(fn (Category $record) => $record->label['fr'] ?? $record->slug)
                        ->multiple()
                        ->preload()
                        ->native(false),

                    Toggle::make('is_active')
                        ->label('Activité visible / réservable')
                        ->default(true)
                        ->inline(false),

                    TextInput::make('sort_order')
                        ->label('Ordre')
                        ->required()
                        ->integer()
                        ->minValue(0)
                        ->default(0),
                ]),

            // ───────────── 2. Contenu ─────────────
            Step::make('Contenu')
                ->description('Description, lieu et accroche')
                ->icon(Heroicon::OutlinedDocumentText)
                ->columns(2)
                ->schema([
                    ...static::translated('description', 'Description', required: true, textarea: true, rows: 6),
                    Grid::make(2)
                        ->schema(static::translated('place', 'Lieu'))
                        ->columnSpanFull()
                        ->visible(fn (Get $get) => ! static::isCircuit($get)),
                    ...static::translated('tag', 'Étiquette / accroche'),
                    static::translatedList('route', 'Itinéraire résumé')
                        ->columnSpanFull()
                        ->visible(fn (Get $get) => static::isCircuit($get)),
                ]),

            // ───────────── 3. Médias ─────────────
            Step::make('Médias')
                ->description('Image principale et galerie')
                ->icon(Heroicon::OutlinedPhoto)
                ->schema([
                    static::imageUpload('image', 'activities')
                        ->label('Image principale')
                        ->helperText('JPG, PNG ou WebP, 5 Mo maximum.'),

                    static::imageUpload('gallery', 'activities/gallery')
                        ->label('Galerie')
                        ->multiple()
                        ->reorderable()
                        ->appendFiles()
                        ->panelLayout('grid')
                        ->maxFiles(12)
                        ->helperText('12 images maximum, 5 Mo chacune. Glisser pour réordonner.'),
                ]),

            // ───────────── 4. Tarifs & durée ─────────────
            Step::make('Tarifs & durée')
                ->description('Prix, durée et horaires')
                ->icon(Heroicon::OutlinedCurrencyEuro)
                ->columns(2)
                ->schema([
                    TextInput::make('price')
                        ->label('Prix')
                        ->numeric()
                        ->minValue(0)
                        ->step(0.01)
                        ->suffix('€'),

                    TextInput::make('private_price')
                        ->label('Prix privé')
                        ->numeric()
                        ->minValue(0)
                        ->step(0.01)
                        ->suffix('€')
                        ->helperText('Laisser vide si aucune option privée.'),

                    Select::make('duration')
                        ->label('Durée')
                        ->options([
                            'half' => 'Demi-journée',
                            'full' => 'Journée',
                        ])
                        ->native(false)
                        ->visible(fn (Get $get) => ! static::isCircuit($get)),

                    TextInput::make('days')
                        ->label('Nombre de jours')
                        ->integer()
                        ->minValue(1)
                        ->maxValue(255)
                        ->suffix('jour(s)')
                        ->required(fn (Get $get) => static::isCircuit($get))
                        ->visible(fn (Get $get) => static::isCircuit($get)),

                    TagsInput::make('slots')
                        ->label('Horaires proposés')
                        ->placeholder('09:00')
                        ->nestedRecursiveRules(['date_format:H:i'])
                        ->helperText('Format HH:mm. Vide : horaires par défaut selon la durée.')
                        ->columnSpanFull()
                        ->visible(fn (Get $get) => ! static::isCircuit($get)),

                    ...static::translated('price_note', 'Note sur le prix'),
                ]),

            // ───────────── 5. Détails ─────────────
            Step::make('Détails')
                ->description('Points forts, inclus, à prévoir')
                ->icon(Heroicon::OutlinedListBullet)
                ->schema([
                    Repeater::make('facts')
                        ->label('Informations clés')
                        ->columns(2)
                        ->schema([
                            TextInput::make('label.fr')->label('Intitulé (FR)')->required(),
                            TextInput::make('label.en')->label('Intitulé (EN)')->required(),
                            TextInput::make('value.fr')->label('Valeur (FR)')->required(),
                            TextInput::make('value.en')->label('Valeur (EN)')->required(),
                        ])
                        ->itemLabel(fn (array $state) => $state['label']['fr'] ?? null)
                        ->collapsible()
                        ->reorderable()
                        ->defaultItems(0)
                        ->addActionLabel('Ajouter une information'),

                    static::translatedList('highlights', 'Points forts'),
                    static::translatedList('included', 'Inclus'),
                    static::translatedList('excluded', 'Non inclus'),
                    static::translatedList('bring', 'À prévoir'),
                    static::translatedList('notes', 'Notes'),
                ]),

            // ───────────── 6. Programme (circuit uniquement) ─────────────
            Step::make('Programme')
                ->description('Étapes du circuit')
                ->icon(Heroicon::OutlinedMap)
                ->visible(fn (Get $get) => static::isCircuit($get))
                ->schema([
                    Repeater::make('stops')
                        ->label('Étapes')
                        ->columns(2)
                        ->schema([
                            TextInput::make('title.fr')->label('Titre (FR)')->required(),
                            TextInput::make('title.en')->label('Titre (EN)')->required(),
                            Textarea::make('text.fr')->label('Description (FR)')->rows(3),
                            Textarea::make('text.en')->label('Description (EN)')->rows(3),
                        ])
                        ->itemLabel(fn (array $state) => $state['title']['fr'] ?? null)
                        ->collapsible()
                        ->cloneable()
                        ->reorderable()
                        ->addActionLabel('Ajouter une étape'),
                ]),
        ];
    }

    protected static function isCircuit(Get $get): bool
    {
        $type = $get('type');

        return $type === ActivityType::Circuit || $type === ActivityType::Circuit->value;
    }

    /** Configuration commune des images : disque public, aperçu et limites. */
    protected static function imageUpload(string $field, string $directory): FileUpload
    {
        return FileUpload::make($field)
            ->image()
            ->disk('public')
            ->directory($directory)
            ->visibility('public')
            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
            ->maxSize(5120)
            ->imageEditor()
            ->openable()
            ->downloadable();
    }

    /**
     * Deux champs (FR / EN) pour une colonne JSON {fr, en}.
     *
     * @return array<\Filament\Schemas\Components\Component>
     */
    protected static function translated(
        string $field,
        string $label,
        bool $required = false,
        bool $textarea = false,
        int $rows = 4,
    ): array {
        $make = fn (string $lang) => $textarea
            ? Textarea::make("{$field}.{$lang}")->rows($rows)
            : TextInput::make("{$field}.{$lang}")->maxLength(255);

        return [
            $make('fr')->label($label.' (FR)')->required($required),
            $make('en')->label($label.' (EN)')->required($required),
        ];
    }

    /** Liste de textes bilingues : [{fr, en}, ...]. */
    protected static function translatedList(string $field, string $label): Repeater
    {
        return Repeater::make($field)
            ->label($label)
            ->columns(2)
            ->schema([
                TextInput::make('fr')->label('FR')->required(),
                TextInput::make('en')->label('EN')->required(),
            ])
            ->defaultItems(0)
            ->reorderable()
            ->addActionLabel('Ajouter');
    }
}
