<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ControleBillet extends Model
{
    protected $table = 'controle_billet';

    protected $primaryKey = 'id_controle';

    public $timestamps = false;

    protected $fillable = [
        'id_billet',
        'token_hash',
        'id_agent',
        'date_controle',
        'resultat_controle',
        'commentaire',
    ];

    protected function casts(): array
    {
        return [
            'id_billet' => 'integer',
            'id_agent' => 'integer',
            'date_controle' => 'datetime',
        ];
    }

    /**
     * Billet associé au contrôle.
     * Peut être null si le QR code scanné est inconnu.
     */
    public function billet(): BelongsTo
    {
        return $this->belongsTo(
            Billet::class,
            'id_billet',
            'id_billet'
        );
    }

    /**
     * Agent ayant effectué le contrôle.
     */
    public function agent(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'id_agent',
            'id'
        );
    }
}
