<?php

namespace App\Filament\Resources\AnalyseResource\Pages;

use App\Filament\Resources\AnalyseResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAnalyses extends ListRecords
{
    protected static string $resource = AnalyseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
