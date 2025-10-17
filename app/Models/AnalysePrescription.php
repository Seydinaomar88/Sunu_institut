<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class AnalysePrescription extends Pivot
{
    protected $table = 'analyse_prescription';

    protected $fillable = [
        'analyse_id',
        'prescription_id',
        'prix',
    ];

    public $incrementing = false;

    public function analyse()
    {
        return $this->belongsTo(Analyse::class);
    }

    public function prescription()
    {
        return $this->belongsTo(Prescription::class);
    }
}
