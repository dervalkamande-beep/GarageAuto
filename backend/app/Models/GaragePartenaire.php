<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GaragePartenaire extends Model
{
    protected $table = 'garages_partenaires';
    protected $primaryKey = 'id_partenaire';
    public $incrementing = true;
    public $timestamps = true;
    protected $fillable = [

        'nom_garage',
        'type_garage',
        'telephone',
        'adresse',
        'latitude',
        'longitude',
        'horaire_ouverture',
        'actif'

    ];
    protected $casts = [
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
    ];
}
