<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VersionDiagnostic extends Model
{
    protected $table = 'versions_diagnostic';
    protected $primaryKey = 'id_version';
    public $incrementing = true;
    public $timestamps = true;
    protected $fillable = [

        'numero_version',
        'description_probleme',
        'cause_probable',
        'pieces_defectueuses',
        'reparation_recommandee',
        'observations',
        'id_diagnostic',
        'id_utilisateur'
    ];
    public function diagnostic()
    {
        return $this->belongsTo(Diagnostic::class, 'id_diagnostic', 'id_diagnostic');
    }
    public function redacteur()
    {
        return $this->belongsTo(Utilisateur::class, 'id_utilisateur', 'id_utilisateur');
    }
    public function photos()
    {
        return $this->hasMany(PhotoReparation::class, 'id_version', 'id_version');
    }
}
