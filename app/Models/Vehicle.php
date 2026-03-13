<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Vehicle extends Model
{
    // protected $fillable = [
    //     'make',
    //     'model',
    //     'year',
    //     'license_plate',
    // ];

    // public function reparations()
    // {
    //     return $this->hasMany(Reparation::class);
    // }




    protected $fillable = [
        'users_id',
        'immatriculation',
        'marque',
        'modele',
        'couleur',
        'annee',
        'kilometrage',
        'carosserie',
        'energie',
        'boite',
    ];

    // Véhicule appartient à un user
    public function user()
    {
        return $this->belongsTo(User::class, 'users_id');
    }

    // Un véhicule a plusieurs réparations
    public function reparations()
    {
        return $this->hasMany(Reparation::class, 'vehicles_id');
    }
}
