<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vehicule extends Model
{
    protected $table = 'vehicules';
    protected $primaryKey = 'id_vehicule';
    public $incrementing = true;
    public $timestamps = true;
    protected $fillable = [

        'marque',
        'modele',
        'immatriculation',
        'kilometrage',
        'carburant',
        'annee_mise_circulation',
        'statut',
        'id_utilisateur',
        'id_categorie',
        'enregistrer_par',
    ];

    public function proprietaire()
    {
        return $this->BelongsTo(Utilisateur::class, 'id_utilisateur', 'id_utilisateur');
    }
    public function categorie()
    {
        return $this->BelongsTo(CategorieVehicule::class, 'id_categorie', 'id_categorie');
    }
    public function enregistrerPar()
    {
        return $this->belongsTo(Utilisateur::class, 'enregistrer_par', 'id_utilisateur');
    }
    public function rendezVous()
    {
        return $this->hasMany(RendezVous::class, 'id_vehicule', 'id_vehicule');
    }
    public function ficheReception()
    {
        return $this->hasMany(FicheReception::class, 'id_vehicule', 'id_vehicule');
    }
}
