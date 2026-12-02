<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Paiement extends Model
{
    protected $table = 'paiement';

    protected $primaryKey = 'id_paiement';

    public $timestamps = false;

    protected $fillable = [
        'id_commande',
        'date_paiement',
        'montant',
        'mode_paiement',
        'statut_paiement',
        'reference_paiement',
    ];

    protected function casts(): array
    {
        return [
            'date_paiement' => 'datetime',
            'montant' => 'decimal:2',
        ];
    }

    public function commande(): BelongsTo
    {
        return $this->belongsTo(
            Commande::class,
            'id_commande',
            'id_commande'
        );
    }
}
