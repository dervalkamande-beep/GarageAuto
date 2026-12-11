<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RendezVous extends Model
{
    protected $table = 'rendez_vous';
    protected $primaryKey = 'id_rendez_vous';
    public $incrementing = true;
    public $timestamps = true;
    protected $fillable = [

        'description_probleme',
        'date_souhaitee',
        'date_confirme',
        'date_proposee',
        'duree_estimee',
        'statut',
        'motif_decision',
        'decide_le',
        'id_vehicule',
        'id_utilisateur',
        'id_service',
        'traiter_par'

    ];
protected $casts = [
    'date_souhaitee' => 'datetime',
    'date_confirme' => 'datetime',
    'date_proposee' => 'datetime',
    'decide_le' => 'datetime',
];
public function vehicule()
{
    return $this->belongsTo(Vehicule::class, 'id_vehicule', 'id_vehicule');
}
public function service()
{
    return $this->belongsTo(Service::class, 'id_service', 'id_service');
}
public function traiterPar()
{
    return $this->belongsTo(Utilisateur::class, 'traiter_par', 'id_utilisateur');
}
public function ficheReception()
{
    return $this->hasOne(FicheReception::class, 'id_rendez_vous', 'id_rendez_vous');
}

}
