<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VersionDevis extends Model
{
    protected $table = 'versions_devis';
    protected $primaryKey = 'id_version_devis';
    public $incrementing = true;
    public $timestamps = true;
    protected $fillable = [

        'numero_version',
        'statut_version',
        'total_ht',
        'taux_tva',
        'total_tva',
        'total_ttc',
        'date_validite',
        'date_envoi_devis',
        'date_acceptation_devis',
        'pdf_devis',
        'commentaire_client',
        'id_devis',
        'id_utilisateur'
    ];
    protected $casts = [
        'taux_tva' => 'decimal:2',
        'date_validite' => 'date',
        'date_envoi_devis' => 'datetime',
        'date_acceptation_devis' => 'datetime',
    ];
    public function devis()
    {
        return $this->belongsTo(Devis::class, 'id_devis', 'id_devis');
    }
    public function redacteur()
    {
        return $this->belongsTo(Utilisateur::class, 'id_utilisateur', 'id_utilisateur');
    }
    public function lignes()
    {
        return $this->hasMany(LigneDevis::class, 'id_version_devis', 'id_version_devis');
    }
    public function facture()
    {
        return $this->hasMany(Facture::class, 'id_version_devis', 'id_version_devis');
    }
}
