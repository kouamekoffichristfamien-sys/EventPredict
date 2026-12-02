<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AffectationAgent extends Model
{
    protected $table = 'affectation_agent';

    public $timestamps = false;

    protected $fillable = [
        'id_utilisateur',
        'id_evenement',
        'date_affectation',
    ];

    protected function casts(): array
    {
        return [
            'date_affectation' => 'datetime',
        ];
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'id_utilisateur',
            'id'
        );
    }

    public function evenement(): BelongsTo
    {
        return $this->belongsTo(
            Evenement::class,
            'id_evenement',
            'id_evenement'
        );
    }
}
