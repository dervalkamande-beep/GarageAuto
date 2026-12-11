<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategorieVehicule extends Model
{
    protected $table = 'categories_vehicules';
    protected $primaryKey = 'id_categorie';
    public $incrementing = true;
    public $timestamps = true;
    protected $fillable =  [

        'nom_categorie',
        'description'

    ];

    public function vehicules()
    {
        return $this->hasMany(Vehicule::class, 'id_categorie', 'id_categorie');
    }
}
