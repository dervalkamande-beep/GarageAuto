<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AffectationMecanicien extends Model
{
    protected $table = 'utilisateurs';
    protected $primaryKey = 'id_utilisateur';
    public $incrementing = true;
    public $timestamps = true;
    protected $fillable = [

        'date_debut_affec',
        'date_fin_affec',
        'motif',
        'id_reparation',
        'id_utilisateur',
        'affecter_par',

    ];
    protected $casts = [
        'date_debut_affec' => 'datetime',
        'date_fin_affec' => 'datetime',
    ];
    public function reparation()
    {
        return $this->belongsTo(Reparation::class, 'id_reparation' , 'id_reparation');
    }
    public function mecanicien()
    {
        return $this->belongsTo(Utilisateur::class, 'id_utilisateur', 'id_utilisateur');
    }
    public function affecterPar()
    {
        return $this->belongsTo(Utilisateur::class, 'affecter_par', 'id_utilisateur');
    }
}
