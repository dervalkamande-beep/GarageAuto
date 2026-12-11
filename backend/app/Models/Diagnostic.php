<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Diagnostic extends Model
{
    protected $table = 'diagnostics';
    protected $primaryKey = 'id_diagnostic';
    public $incrementing = true;
    public $timestamps = true;
    protected $fillable = [

        'statut_validation',
        'date_validation',
        'id_reparation',
        'valider_par'
    ];
    protected $casts = [
        'date_validation' => 'datetime',
    ];
    public function reparation()
    {
        return $this->belongsTo(Reparation::class, 'id_reparation', 'id_reparation');
    }
    public function valider()
    {
        return $this->belongsTo(Utilisateur::class, 'valider_par', 'id_utilisateur');
    }
    public function versions()
    {
        return $this->hasMany(VersionDiagnostic::class, 'id_diagnostic', 'id_diagnostic');
    }
}
