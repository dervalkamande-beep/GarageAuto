<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Devis extends Model
{
    protected $table = 'devis';
    protected $primaryKey = 'id_devis';
    public $incrementing = true;
    public $timestamps = true;
    protected $fillable = [

        'numero_devis',
        'id_reparation',
        'id_utilisateur',
    ];
    public function reparation()
    {
        return $this->belongsTo(Reparation::class, 'id_reparation', 'id_reparation');
    }
    public function createur()
    {
        return $this->belongsTo(Utilisateur::class, 'id_utilisateur', 'id_utilisateur');
    }
    public function versions()
    {
        return $this->hasMany(VersionDevis::class, 'id_devis', 'id_devis');
    }
}
