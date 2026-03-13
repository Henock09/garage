<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Reparation extends Model
{
    protected $fillable = [
        'vehicles_id',
        'techniciens_id',
        'date',
        'duree_main_oeuvre',
        'objet_reparation',
        'cout',
    ];

    /**
     * Les champs qui sont automatiquement castés vers des types natifs
     */
    protected $casts = [
        'date' => 'date:Y-m-d',
        'duree_main_oeuvre' => 'datetime:H:i',
        'cout' => 'decimal:2',
    ];

    /**
     * Relation avec le véhicule (obligatoire)
     */
    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class, 'vehicles_id')
                    ->withDefault(['immatriculation' => 'Véhicule supprimé']);
    }

    /**
     * Relation avec le technicien (optionnel)
     */
    public function technicien()
    {
        return $this->belongsTo(Technicien::class, 'techniciens_id')
                    ->withDefault(['nom' => 'Non assigné']);
    }

    /**
     * Accesseur pour le coût formaté
     */
    protected function cout(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => number_format($value, 2) . ' €',
        );
    }

    /**
     * Scope pour les réparations récentes
     */
    // public function scopeRecentes($query, $jours = 30)
    // {
    //     return $query->where('date', '>=', now()->subDays($jours));
    // }

    /**
     * Scope pour filtrer par véhicule
     */
    public function scopePourVehicule($query, $vehicleId)
    {
        return $query->where('vehicles_id', $vehicleId);
    }

    /**
     * Scope pour filtrer par technicien
     */
    public function scopePourTechnicien($query, $technicienId)
    {
        return $query->where('techniciens_id', $technicienId);
    }

    /**
     * Calcul du coût total des réparations d'un véhicule
     */
    public function scopeCoutTotal($query)
    {
        return $query->selectRaw('vehicles_id, SUM(cout) as total_cout')
                     ->groupBy('vehicles_id');
    }

    /**
     * Vérifier si la réparation a été faite aujourd'hui
     */
    public function estAujourdhui()
    {
        return $this->date->isToday();
    }

    /**
     * Vérifier si la réparation est récente (7 derniers jours)
     */
    public function estRecente()
    {
        return $this->date->gte(now()->subDays(7));
    }

    /**
     * Durée formatée pour affichage
     */
    public function getDureeFormateeAttribute()
    {
        if (!$this->duree_main_oeuvre) {
            return 'N/C';
        }
        
        $duree = \Carbon\Carbon::parse($this->duree_main_oeuvre);
        return $duree->format('H:i');
    }
}
