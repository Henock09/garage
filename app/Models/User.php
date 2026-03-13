<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        ];

    // Un user possède plusieurs véhicules
    public function vehicles()
    {
        return $this->hasMany(Vehicle::class, 'users_id');
    }

    // Un user possède plusieurs réparations (via véhicules)
    public function reparations()
    {
        return $this->hasManyThrough(Reparation::class, Vehicle::class, 'users_id', 'vehicles_id');
    }
}
