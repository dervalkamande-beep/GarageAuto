<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationsApp extends Model
{
    protected $table = 'notifications_apps';
    protected $primaryKey = 'id_notification';
    public $incrementing = true;
    public $timestamps = true;
    protected $fillable = [

        'type_notification',
        'titre_notif',
        'message',
        'donnees',
        'date_lecture',
        'cle_unique',
        'id_utilisateur',

    ];
    protected $casts = [
        'donnees' => 'array',
        'date_lecture' => 'datetime',
    ];
    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, "id_utilisateur", "id_utilisateur");
    }
}
