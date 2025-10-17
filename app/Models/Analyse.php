<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Analyse extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'prix',
    ];

    public function prescriptions()
    {
        return $this->belongsToMany(Prescription::class)
                    ->withPivot('prix')
                    ->withTimestamps();
    }
}
