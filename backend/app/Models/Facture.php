<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Facture extends Model
{
    protected $table = 'factures';
    protected $primaryKey = 'id_facture';
    public $incrementing = true;
    public $timestamps = true;
    protected $fillable = [

        'numero_facture',
        'statut',
        'tatal_ht',
        'taux_tva',
        'montant_tva',
        'total_ttc',
        'montant_paye',
        'date_publication',
        'motif_annulation',
        'pdf_facture',
        'id_reparation',
        'id_version_devis',
        'publier_par'
    ];
    protected $casts = [
        'taux_tva' => 'decimal:2',
        'date_publication' => 'datetime',
    ];
    public function reparation()
    {
        return $this->belongsTo(Reparation::class, 'id_reparation', 'id_reparation');
    }
    public function versionDevis()
    {
        return $this->belongsTo(VersionDevis::class, 'id_version_devis', 'id_version_devis');
    }
    public function publierPar()
    {
        return $this->belongsTo(Utilisateur::class, 'publier_par', 'id_utilisateur');
    }
    public function lignes()
    {
        return $this->hasMany(LigneFacture::class, 'id_facture', 'id_facture');
    }
    public function paiements()
    {
        return $this->hasMany(Paiement::class, 'id_facture', 'id_facture');
    }
}
