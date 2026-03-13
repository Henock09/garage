<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Technicien extends Model
{
    // protected $fillable = [
    //     'name',
    //     'email',
    //     'phone',
    // ];

    // public function reparations()
    // {
    //     return $this->hasMany(Reparation::class);
    // }


    protected $fillable = [
        'nom',
        'prenom',
        'contact',
        'specialite',
        'statut',
    ];

    // Un technicien effectue plusieurs réparations (optionnel)
    public function reparations()
    {
        return $this->hasMany(Reparation::class, 'techniciens_id');
    }

}
