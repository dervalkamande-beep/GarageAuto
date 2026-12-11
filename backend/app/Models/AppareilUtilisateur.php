<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppareilUtilisateur extends Model
{
    protected $table = 'appareils_utilisateurs';
    protected $primaryKey = 'id_appareil';
    public $incrementing = true;
    public $timestamps = true;
    protected $fillable = [

        'jeton_push',
        'plateforme',
        'derniere_ativite',
        'id_utilisateur'

    ];

    protected $casts = [
        'derniere_activite' => 'datetime',
    ];
    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, "id_utilisateur", "id_utilisateur");
    }
}
