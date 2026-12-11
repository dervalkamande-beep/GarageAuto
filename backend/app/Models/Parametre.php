<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Parametre extends Model
{
    protected $table = 'parametres';
    protected $primaryKey = 'id_parametre';
    public $incrementing = true;
    public $timestamps = true;
    protected $fillable = [

        'cle',
        'valeur_reglage',
        'description'
    ];
}
