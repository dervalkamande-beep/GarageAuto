<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhotoReparation extends Model
{
    protected $table = 'photos_reparation';
    protected $primaryKey = 'id_photo_reparation';
    public $incrementing = true;
    public $timestamps = true;
    protected $fillable = [

        'type',
        'chemin',
        'legende',
        'visible_client',
        'id_reparation',
        'id_utilisateur',
        'id_version',

    ];
    protected $casts = [
        'visible_client' => 'boolean',
    ];
    public function reparation()
    {
        return $this->belongsTo(Reparation::class, 'id_reparation', 'id_reparation');
    }
    public function photographe()
    {
        return $this->belongsTo(Utilisateur::class, 'id_utilisateur', 'id_utilisateur');
    }
    public function versionDiagnostic()
    {
        return $this->belongsTo(VersionDiagnostic::class, 'id_version', 'id_version');
    }
}
