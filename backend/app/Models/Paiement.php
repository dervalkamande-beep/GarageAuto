<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paiement extends Model
{
    protected $table = 'paiements';
    protected $primaryKey = 'id_paiement';
    public $incrementing = true;
    public $timestamps = true;
    protected $fillable = [

        'montant_paiement',
        'mode_paiement',
        'telephone_debiter',
        'reference_interne',
        'reference_prestataire',
        'statut_paiement',
        'date_paiement',
        'motif_echec',
        'numero_de_recu',
        'recu_pdf',
        'id_facture',
        'id_utilisateur'
    ];
    protected $casts = [
        'date_paiement' => 'datetime',
    ];
    public function facture()
    {
        return $this->belongsTo(Facture::class, 'id_facture', 'id_facture');
    }
    public function initiateur()
    {
        return $this->belongsTo(Utilisateur::class, 'id_utilisateur', 'id_utilisateur');
    }
    public function evenementsWebhook()
    {
        return $this->hasMany(EvenementWebhook::class, 'id_paiement', 'id_paiement');
    }

}
