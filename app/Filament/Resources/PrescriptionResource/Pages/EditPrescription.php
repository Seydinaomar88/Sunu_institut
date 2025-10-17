<?php

namespace App\Filament\Resources\PrescriptionResource\Pages;

use App\Filament\Resources\PrescriptionResource;
use App\Models\Patient;
use Filament\Resources\Pages\EditRecord;

class EditPrescription extends EditRecord
{
    protected static string $resource = PrescriptionResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (!empty($data['patient_id'])) {
            $patient = Patient::find($data['patient_id']);
            $data['patient_name'] = $patient?->nom ?? $data['patient_name'];
        }
        return $data;
    }
}
