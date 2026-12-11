<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Symfony\Component\VarDumper\Caster\UninitializedStub;

class MouvementStock extends Model
{
    protected $table = 'mouvements_stock';
    protected $primaryKey = 'id_mouvement';
    public $incrementing = true;
    public $timestamps = true;
    protected $fillable = [

        'type_mouvement',
        'variation',
        'stock_apres_mouvement',
        'motif',
        'id_piece',
        'id_utilisateur',
        'id_fournisseur',
        'id_utilisation'
    ];
    public function piece()
    {
        return $this->belongsTo(Piece::class, 'id_piece', 'id_piece');
    }
    public function auteur()
    {
        return $this->belongsTo(Utilisateur::class, 'id_utilisateur', 'id_utilisateur');
    }
    public function fournisseur()
    {
        return $this->belongsTo(Fournisseur::class, 'id_fournisseur', 'id_fournisseur');
    }
    public function utilisation()
    {
        return $this->belongsTo(UtilisationPiece::class, 'id_utilisation', 'id_utilisation');
    }
}
