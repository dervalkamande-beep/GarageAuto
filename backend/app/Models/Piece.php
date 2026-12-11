<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Piece extends Model
{
    protected $table = 'pieces';
    protected $primaryKey = 'id_piece';
    public $incrementing = true;
    public $timestamps = true;
    protected $fillable = [

        'reference_piece',
        'nom_piece',
        'categorie_piece',
        'prix_achat_piece',
        'prix_vente_piece',
        'quantite_stock',
        'seuil_alerte',
        'unite',
        'statut',
        'id_fournisseur'
    ];
    public function fournisseur()
    {
        return $this->belongsTo(Fournisseur::class, 'id_fournisseur', 'id_fournisseur');
    }
    public function mouvements()
    {
        return $this->hasMany(MouvementStock::class, 'id_piece', 'id_piece');
    }
    public function utilisations()
    {
        return $this->hasMany(UtilisationPiece::class, 'id_piece', 'id_piece');
    }
    public function lignesDevis()
    {
        return $this->hasMany(LigneDevis::class, 'id_piece', 'id_piece');
    }
    public function lignesFacture()
    {
        return $this->hasMany(LigneFacture::class, 'id_piece', 'id_piece');
    }
}
