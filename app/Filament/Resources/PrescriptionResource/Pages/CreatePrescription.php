<?php

namespace App\Filament\Resources\PrescriptionResource\Pages;

use App\Filament\Resources\PrescriptionResource;
use App\Models\Patient;
use Filament\Resources\Pages\CreateRecord;

class CreatePrescription extends CreateRecord
{
    protected static string $resource = PrescriptionResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (!empty($data['patient_id'])) {
            $patient = Patient::find($data['patient_id']);
            $data['patient_name'] = $patient?->nom ?? $data['patient_name'];
        }
        return $data;
    }
}
