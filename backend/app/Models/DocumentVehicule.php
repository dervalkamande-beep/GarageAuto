<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentVehicule extends Model
{
    protected $table = 'documents_vehicules';
    protected $primaryKey = 'id_document';
    public $incrementing = true;
    public $timestamps = true;
    protected $fillable = [

        'type_document',
        'date_expiration',
        'fichier_chemin',
        'id_vehicule'

    ];

    protected $casts = [
        'date_expiration' => 'date',
    ];
    public function vehicule()
    {
        return $this->belongsTo(Vehicule::class, 'id_vehicule', 'id_vehicule');
    }
}
