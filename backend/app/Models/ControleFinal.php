<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ControleFinal extends Model
{
    protected $table = 'controle_final';
    protected $primaryKey = 'id_control';
    public $incrementing = true;
    public $timestamps = true;
    protected $fillable = [

        'resultat',
        'observations',
        'date_control',
        'id_reparation',
        'id_utilisateur'
    ];
    protected $casts = [
        'date_control' => 'datetime',
    ];
    public function reparation()
    {
        return $this->belongsTo(Reparation::class, 'id_reparation', 'id_reparation');
    }
    public function mecanicien()
    {
        return $this->belongsTo(Utilisateur::class, 'id_utilisateur', 'id_utilisateur');
    }
}
