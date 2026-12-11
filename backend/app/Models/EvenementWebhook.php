<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EvenementWebhook extends Model
{
    protected $table = 'evenements_webhook';
    protected $primaryKey = 'id_webhook';
    public $incrementing = true;
    public $timestamps = true;
    protected $fillable = [

        'prestataire',
        'identifiant',
        'reference_transaction',
        'contenu_recu',
        'traiter',
        'date_traitement',
        'erreur',
        'date_reception',
        'signature_valide',
        'id_paiement'
    ];
    protected $casts = [
        'contenu_recu' => 'array',
        'traiter' => 'boolean',
        'signature_valide' => 'boolean',
        'date_traitement' => 'datetime',
        'date_reception' => 'datetime',
    ];
    public function paiement()
    {
        return $this->belongsTo(Paiement::class, 'id_paiement', 'id_paiement');
    }
}
