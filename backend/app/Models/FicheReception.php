<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FicheReception extends Model
{
    protected $table = 'fiches_recpetion';
    protected $primaryKey = 'id_fiche';
    public $incrementing = true;
    public $timestamps = true;
    protected $fillable = [

        'kilometrage',
        'etat_general',
        'dommage_existant',
        'observations',
        'signature_client_chemin',
        'signature_receptionnaire',
        'pdf_chemin',
        'date_reception',
        'id_vehicule',
        'id_utilisateur',
        'id_rendez_vous'

    ];
    protected $casts = [
        'date_reception' => 'datetime',
    ];
    public function vehicule()
    {
        return $this->belongsTo(Vehicule::class, 'id_vehicule', 'id_vehicule');
    }
    public function receptionnaire()
    {
        return $this->belongsTo(Utilisateur::class, 'id_utilisateur', 'id_utilisateur');
    }
    public function rendezVous()
    {
        return $this->belongsTo(RendezVous::class, 'id_rendez_vous', 'id_rendez_vous');
    }
    public function reparation()
    {
        return $this->hasOne(Reparation::class, 'id_fiche', 'id_fiche');
    }
    
}
