<?php

namespace App\Filament\Resources\AnalyseResource\Pages;

use App\Filament\Resources\AnalyseResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAnalyse extends EditRecord
{
    protected static string $resource = AnalyseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
    protected function getSavedNotificationTitle(): ?string
{
    return 'Analyse updated';
}
}
