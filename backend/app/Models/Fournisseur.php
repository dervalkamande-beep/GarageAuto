<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fournisseur extends Model
{
    protected $table = 'fournisseurs';
    protected $primaryKey = 'id_fournisseur';
    public $incrementing = true;
    public $timestamps = true;
    protected $fillable = [

        'nom_fournisseur',
        'telephone',
        'email',
        'adresse',
        'statut'

    ];
    public function pieces()
    {
        return $this->hasMany(Piece::class, 'id_fournisseur', 'id_fournisseur');
    }
    public function mouvementsStock()
    {
        return $this->hasMany(MouvementStock::class, 'id_fournisseur', 'id_fournisseur');
    }

}
