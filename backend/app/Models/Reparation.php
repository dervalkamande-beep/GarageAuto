<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reparation extends Model
{
    protected $table = 'reparations';
    protected $primaryKey = 'id_reparation';
    public $incrementing = true;
    public $timestamps = true;
    protected $fillable = [

        'numero_dossier',
        'description_probleme',
        'statut',
        'date_debut_reelle',
        'date_fin_reelle',
        'date_sortie_prevue',
        'remis_le',
        'kilometrage_sortie',
        'signature_remis_chemin',
        'pdf_remis_chemin',
        'id_fiche',
        'id_utilisateur',
        'remis_par'

    ];
    protected $casts = [
        'date_debut_reelle' => 'date',
        'date_fin_reelle' => 'date',
        'date_sortie_prevue' => 'date',
        'remis_le' => 'date',
    ];
    public function ficheReception()
    {
        return $this->belongsTo(FicheReception::class, 'id_fiche', 'id_fiche');
    }
    public function ouvertePar()
    {
        return $this->belongsTo(Utilisateur::class, 'id_utilisateur', 'id_utilisateur');
    }
    public function remisPar()
    {
        return $this->belongsTo(Utilisateur::class, 'id_utilisateur', 'id_utilisateur');
    }
    public function affectations()
    {
        return $this->hasMany(AffectationMecanicien::class, 'id_reparation', 'id_reparation');
    }
    public function historiquesStatut()
    {
        return $this->hasMany(HistoriqueStatut::class, 'id_reparation', 'id_reparation');
    }
    public function diagnostic()
    {
        return $this->hasOne(Diagnostic::class, 'id_reparation', 'id_reparation');
    }
    public function photo()
    {
        return $this->hasMany(PhotoReparation::class, 'id_reparation', 'id_reparation');
    }
    public function controlesFinaux()
    {
        return $this->hasMany(ControleFinal::class, 'id_reparation', 'id_reparation');
    }
    public function utilisationsPieces()
    {
        return $this->hasMany(UtilisationPiece::class, 'id_reparation','id_reparation');
    }
    public function devis()
    {
        return $this->hasOne(Devis::class, 'id_reparation', 'id_reparation');
    }
    public function facture()
    {
        return $this->hasOne(Facture::class, 'id_reparation', 'id_reparation');
    }

}
