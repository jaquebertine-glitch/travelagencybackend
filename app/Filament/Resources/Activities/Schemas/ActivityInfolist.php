<?php

namespace App\Filament\Resources\Activities\Schemas;

use App\Models\Activity;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ActivityInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('type')
                    ->badge(),
                TextEntry::make('slug'),
                TextEntry::make('name')
                    ->columnSpanFull(),
                TextEntry::make('description')
                    ->columnSpanFull(),
                TextEntry::make('place')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('route')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('tag')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('duration')
                    ->placeholder('-'),
                TextEntry::make('kind')
                    ->placeholder('-'),
                TextEntry::make('days')
                    ->numeric()
                    ->placeholder('-'),
                ImageEntry::make('image')
                    ->placeholder('-'),
                TextEntry::make('gallery')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('price')
                    ->money()
                    ->placeholder('-'),
                TextEntry::make('private_price')
                    ->money()
                    ->placeholder('-'),
                TextEntry::make('price_note')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('slots')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('facts')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('highlights')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('stops')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('included')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('excluded')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('notes')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('bring')
                    ->placeholder('-')
                    ->columnSpanFull(),
                IconEntry::make('is_active')
                    ->boolean(),
                TextEntry::make('sort_order')
                    ->numeric(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('deleted_at')
                    ->dateTime()
                    ->visible(fn (Activity $record): bool => $record->trashed()),
            ]);
    }
}
