<?php

namespace App\Filament\Resources\Activities\Pages;

use App\Filament\Resources\Activities\ActivityResource;
use Filament\Resources\Pages\CreateRecord;

class CreateActivity extends CreateRecord
{
    protected static string $resource = ActivityResource::class;

    protected function getFormActions(): array
    {
        return []; // le wizard fournit son propre bouton
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Activité créée avec succès';
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
