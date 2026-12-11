<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LigneDevis extends Model
{
    protected $table = 'lignes_devis';
    protected $primaryKey = 'id_ligne';
    public $incrementing = true;
    public $timestamps = true;
    protected $fillable = [

        'odre',
        'type',
        'designation',
        'quantite',
        'prix_unitaire',
        'total_ligne',
        'id_version_devis',
        'id_piece'
    ];
    public function versionDevis()
    {
        return $this->belongsTo(VersionDevis::class, 'id_ligne', 'id_ligne');
    }
    public function piece()
    {
        return $this->belongsTo(Piece::class, 'id_piece', 'id_piece');
    }

}
