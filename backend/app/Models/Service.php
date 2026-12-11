<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $table = 'services';
    protected $primaryKey = 'id_service';
    public $incrementing = true;
    public $timestamps = true;
    protected $fillable = [

        'nom_service',
        'description',
        'prix_indicatif',
        'duree_estimee_min',
        'actif',

    ];
    protected $casts = [
        'actif' => 'boolean',
    ];
    public function rendezVous()
    {
        return $this->belongsTo(RendezVous::class, 'id_service', 'id_service');
    }
}
