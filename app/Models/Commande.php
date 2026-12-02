<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Commande extends Model
{
    protected $table = 'commande';
    protected $primaryKey = 'id_commande';
    public $timestamps = false;

    protected $fillable = [
        'id_client',
        'date_commande',
        'montant_total',
        'statut_commande',
        'date_expiration',
    ];

    protected function casts(): array
    {
        return [
            'date_commande' => 'datetime',
            'date_expiration' => 'datetime',
            'montant_total' => 'decimal:2',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_client', 'id');
    }

    public function lignes(): HasMany
    {
        return $this->hasMany(LigneCommande::class, 'id_commande', 'id_commande');
    }

    /** Historique complet des tentatives de paiement. */
    public function paiements(): HasMany
    {
        return $this->hasMany(Paiement::class, 'id_commande', 'id_commande');
    }

    /**
     * Dernière tentative de paiement (compatibilité avec les vues
     * qui utilisent $commande->paiement).
     */
    public function paiement(): HasOne
    {
        return $this->hasOne(Paiement::class, 'id_commande', 'id_commande')
            ->latestOfMany('id_paiement');
    }

    /** La réservation de 15 minutes est-elle écoulée ? */
    public function estExpiree(): bool
    {
        return $this->statut_commande === 'en_attente'
            && $this->date_expiration !== null
            && $this->date_expiration->isPast();
    }
}
