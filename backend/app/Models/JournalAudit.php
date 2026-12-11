<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JournalAudit extends Model
{
    protected $table = 'journal_audits';
    protected $primaryKey = 'id_journal';
    public $incrementing = true;
    public $timestamps = true;
    protected $fillable = [

        'action',
        'type_entite',
        'id_entite',
        'ancienne_valeur',
        'nouvelle_valeur',
        'id_utilisateur'
    ];
    protected $casts = [
        'ancienne_valeur' => 'array',
        'nouvelle_valeur' => 'array',
    ];
    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'id_utilisateur', 'id_utilisateur');
    }
}
