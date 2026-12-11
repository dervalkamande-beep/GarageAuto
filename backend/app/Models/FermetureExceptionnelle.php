<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FermetureExceptionnelle extends Model
{
    protected $table = 'fermetures_exceptionnelles';
    protected $primaryKey = 'id_fermeture';
    public $incrementing = true;
    public $timestamps = true;
    protected $fillable = [

        'date_debut',
        'date_fin',
        'motif',
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin' => 'date'
    ];
}
