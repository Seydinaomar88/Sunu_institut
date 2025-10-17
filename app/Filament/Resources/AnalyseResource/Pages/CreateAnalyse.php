<?php

namespace App\Filament\Resources\AnalyseResource\Pages;

use App\Filament\Resources\AnalyseResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateAnalyse extends CreateRecord
{
    protected static string $resource = AnalyseResource::class;
        protected function getRedirectUrl(): string
      {
        return $this->getResource()::getUrl('index');
    }
    protected function getCreatedNotificationTitle(): ?string
{
    return 'Analyse created';
}
}
