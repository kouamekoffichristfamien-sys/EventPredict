<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JournalAudit extends Model
{
    protected $table = 'journal_audit';

    protected $primaryKey = 'id_audit';

    public $timestamps = false;

    protected $fillable = [
        'id_utilisateur',
        'role_utilisateur',
        'action',
        'module',
        'id_element',
        'anciennes_valeurs',
        'nouvelles_valeurs',
        'description',
        'adresse_ip',
        'user_agent',
        'date_action',
    ];

    protected function casts(): array
    {
        return [
            'anciennes_valeurs' => 'array',
            'nouvelles_valeurs' => 'array',
            'date_action' => 'datetime',
        ];
    }

    public function utilisateur(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'id_utilisateur',
            'id'
        );
    }
}
