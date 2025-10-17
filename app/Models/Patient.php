<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'prenom',
        'nom',
        'date_naissance',
        // ajoute d'autres colonnes si nécessaire
    ];

    public function prescriptions()
    {
        return $this->hasMany(Prescription::class);
    }
}
