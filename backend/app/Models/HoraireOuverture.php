<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HoraireOuverture extends Model
{
    protected $table = 'horaire_ouverture';
    protected $primaryKey = 'id_horaire';
    public $incrementing = true;
    public $timestamps = true;
    protected $fillable = [

        'jour_semaine',
        'heure_ouverture',
        'heure_fermeture',
        'pause_debut',
        'pause_fin',
        'duree_creneau',
        'capacite_par_creneau',
        'date_effet'

    ];
    protected $casts = [
        'date_effet' => 'date',

    ];
}
