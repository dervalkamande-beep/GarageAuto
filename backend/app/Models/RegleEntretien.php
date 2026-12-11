<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegleEntretien extends Model
{
    protected $table = 'regles_entretien';
    protected $primaryKey = 'id_entretien';
    public $incrementing = true;
    public $timestamps = true;
    protected $fillable = [

        'intervalle_km',
        'intervalle_mois',
        'id_service',
        'id_categorie'

    ];

    public function service()
    {
        return $this->belongsTo(Service::class, 'id_service', 'id_servie');
    }
    public function categorie()
    {
        return $this->belongsTo(CategorieVehicule::class, 'id_categorie', 'id_categorie');
    }
    public function suivis()
    {
        return $this->hasMany(SuiviEntretien::class, 'id_entretien', 'id_entretien');
    }
}
