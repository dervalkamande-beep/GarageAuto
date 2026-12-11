<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LigneFacture extends Model
{
    protected $table = 'lignes_facture';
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
        'id_facture',
        'id_piece'
    ];
    public function facture()
    {
        return $this->belongsTo(Facture::class, 'id_facture', 'id_facture');
    }
    public function piece()
    {
        return $this->belongsTo(Piece::class, 'id_piece', 'id_piece');
    }
}
