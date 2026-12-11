<?php

namespace App\Models;


use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use PHPUnit\Framework\MockObject\ReturnValueNotConfiguredException;

class Utilisateur extends Authenticatable
{
    use HasApiTokens;

    protected $table = 'utilisateurs';
    protected $primaryKey = 'id_utilisateur';
    public $incrementing = true;
    public $timestamps = true;
    protected $fillable = [

        'nom',
        'prenom',
        'email',
        'telephone',
        'adresse',
        'mot_de_passe',
        'role',
        'statut',
        'langue',
        'photo_chemin',
        'preference_notification',
    ];
    protected $hidden = [
        'mot_de_passe',
    ];
    protected $casts = [
        'mot_de_passe' => 'hashed',
        'preference_notification' => 'array',
    ];

        public function getAuthPassword()
        {
            return $this->mot_de_passe;
        }
    public function vehicules()
    {
        return $this->hasMany(Vehicule::class, 'id_utilisateur', 'id_utilisateur');
    }
    public function vehiculesEnregistrer()
    {
        return $this->hasMany(Vehicule::class, 'enregistrer_par', 'id_utilisateur');
    }
    public function appareil()
    {
        return $this->hasMany(AppareilUtilisateur::class, 'id_utilisateur', 'id_utilisateur');
    }
    public function notifications()
    {
        return $this->hasMany(NotificationsApp::class, 'id_utilisateur', 'id_utilisateur');
    }
    public function journaux()
    {
        return $this->hasMany(JournalAudit::class, 'id_utilisateur', 'id_utilisateur');
    }
    public function rendezVous()
    {
        return $this->hasMany(RendezVous::class, 'id_utilisateur', 'id_utilisateur');
    }
    public function rendezVousTraiter()
    {
        return $this->hasMany(RendezVous::class, 'traiter_par', 'id_utilisateur');
    }
    public function fichesReception()
    {
        return $this->hasMany(FicheReception::class, 'id_utilisateur', 'id_utilisateur');
    }
    public function reparationOuverte()
    {
        return $this->hasMany(Reparation::class, 'id_utilisateur', 'id_utilisateur');
    }
    public function reparationRemise()
    {
        return $this->hasMany(Reparation::class, 'remis_par', 'id_utilisateur');
    }
    public function affectations()
    {
        return $this->hasMany(AffectationMecanicien::class, 'id_utilisateur', 'id_utilisateur');
    }
    public function affectationDecider() {
        return $this->hasMany(AffectationMecanicien::class, 'affecter_par', 'id_utilisateur');
    }
    public function historiquesStatut()
    {
        return $this->hasMany(HistoriqueStatut::class, 'id_utilisateur', 'id_utilisateur');
    }
    public function diagnosticValider()
    {
        return $this->hasMany(Diagnostic::class, 'valider_par', 'id_utilisateur');
    }
    public function versionsDiagnostic()
    {
        return $this->hasMany(VersionDiagnostic::class, 'id_utilisateur', 'id_utilisateur');
    }
    public function photosReparation()
    {
        return $this->hasMany(PhotoReparation::class, 'id_utilisateur', 'id_utilisateur');
    }
    public function controlesFinaux()
    {
        return $this->hasMany(ControleFinal::class, 'id_utilisateur', 'id_utilisateur');
    }
    public function utilisationsPieces()
    {
        return $this->hasMany(UtilisationPiece::class, 'id_utilisateur','id_utilisateur');
    }
    public function utilisationsValidee()
    {
        return $this->hasMany(UtilisationPiece::class, 'valider_par','id_utilisateur');
    }
    public function mouvementsStock()
    {
        return $this->hasMany(MouvementStock::class, 'id_utilisateur', 'id_utilisateur');
    }
    public function devisCrees()
    {
        return $this->hasMany(Devis::class, 'id_utilisateur', 'id_utilisateur');
    }
    public function versionsDevis()
    {
        return $this->hasMany(VersionDevis::class, 'id_utilisateur', 'id_utilisateur');
    }
    public function facturesPubliees()
    {
        return $this->hasMany(Facture::class, 'publier_par', 'id_utilisateur');
    }
    public function paiements()
    {
        return $this->hasMany(Paiement::class, 'id_utilisateur', 'id-utilisateur');
    }

}
