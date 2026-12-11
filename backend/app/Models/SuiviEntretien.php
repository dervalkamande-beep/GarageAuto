<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuiviEntretien extends Model
{
    protected $table = 'suivis_entretiens';
    protected $primaryKey = 'id_entretien';
    public $incrementing = true;
    public $timestamps = true;
    protected $fillable = [

        'date_dernier_entretien',
        'dernier_km',
        'date_echeance',
        'echeance_km',
        'statut',
        'id_vehicule',
        'id_entretien'

    ];
    protected $casts = [
        'date_dernier_entretien' => 'date',
        'date_echeance' => 'date',
    ];

    public function vehicule()
    {
        return $this->belongsTo(Vehicule::class, 'id_vehicule', 'id_vehicule');
    }
    public function regle()
    {
        return $this->belongsTo(RegleEntretien::class, 'id_entretien', 'id_entretien');
    }
}
