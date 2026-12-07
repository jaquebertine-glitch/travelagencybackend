<?php

namespace App\Enums;

use BackedEnum;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Filament\Support\Icons\Heroicon;

enum ActivityType: string implements HasLabel, HasColor, HasIcon
{
    case Excursion = 'excursion';
    case Circuit = 'circuit';

    public function getLabel(): string
    {
        return match ($this) {
            self::Excursion => 'Excursion',
            self::Circuit => 'Circuit',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Excursion => 'info',
            self::Circuit => 'warning',
        };
    }

    public function getIcon(): string|BackedEnum|null
    {
        return match ($this) {
            self::Excursion => Heroicon::OutlinedSun,
            self::Circuit => Heroicon::OutlinedMap,
        };
    }
}
