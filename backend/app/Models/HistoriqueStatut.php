<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistoriqueStatut extends Model
{
    protected $table = 'historiques_statuts';
    protected $primaryKey = 'id_historique_statut';
    public $incrementing = true;
    public $timestamps = true;
    protected $fillable = [

        'ancien_statut',
        'nouveau_statut',
        'commentaire',
        'id_reparation',
        'id_utilisateur'

    ];
    public function reparation()
    {
        return $this->belongsTo(Reparation::class, 'id_reparation', 'id_reparation');
    }
    public function auteur()
    {
        return $this->belongsTo(Utilisateur::class, 'id_utilisateur', 'id_utilisateur');
    }
}
