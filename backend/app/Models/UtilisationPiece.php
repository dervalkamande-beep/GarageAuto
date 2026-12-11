<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Pest\Mutate\Mutators\Visibility\FunctionPublicToProtected;

class UtilisationPiece extends Model
{
    protected $table = 'utilisations_pieces';
    protected $primaryKey = 'id_utilisation';
    public $incrementing = true;
    public $timestamps = true;
    protected $fillable = [

        'quantite_utiliser',
        'statut',
        'date_validation',
        'id_piece',
        'id_reparation',
        'id_utilisateur',
        'valider_par'
    ];
    protected $casts = [
        'date_validation' => 'datetime',
    ];
    public function piece()
    {
        return $this->belongsTo(Piece::class, 'id_piece', 'id_piece');
    }
    public function reparation()
    {
        return $this->belongsTo(Reparation::class, 'id_reparation', 'id_reparation');
    }
    public Function declarant()
    {
        return $this->belongsTo(Utilisateur::class, 'id_utilisateur', 'id_utilisateur');
    }
    public function validerPar()
    {
        return $this->belongsTo(Utilisateur::class, 'valider_par', 'id_utilisateur');
    }
    public function mouvement()
    {
        return $this->hasOne(MouvementStock::class, 'id_utilisateur', 'id_utilisateur');
    }

}
