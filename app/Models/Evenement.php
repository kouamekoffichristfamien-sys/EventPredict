<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Evenement extends Model
{
    protected $table = 'evenement';
    protected $primaryKey = 'id_evenement';
    public $timestamps = false;

    protected $fillable = [
        'id_organisateur',
        'titre',
        'description',
        'type_evenement',
        'ville',
        'lieu',
        'image',
        'date_debut',
        'date_fin',
        'capacite',
        'statut',
        'artiste_populaire',
        'prix_moyen_fcfa',
        'jours_promo',
        'date_creation',
    ];

    protected function casts(): array
    {
        return [
            'date_debut' => 'datetime',
            'date_fin' => 'datetime',
            'date_creation' => 'datetime',
            'artiste_populaire' => 'boolean',
            'capacite' => 'integer',
            'prix_moyen_fcfa' => 'decimal:2',
            'jours_promo' => 'integer',
        ];
    }

    public function organisateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_organisateur', 'id');
    }

    public function categoriesBillets(): HasMany
    {
        return $this->hasMany(CategorieBillet::class, 'id_evenement', 'id_evenement');
    }

    public function affectationsAgents(): HasMany
    {
        return $this->hasMany(AffectationAgent::class, 'id_evenement', 'id_evenement');
    }

    public function predictions(): HasMany
    {
        return $this->hasMany(Prediction::class, 'id_evenement', 'id_evenement');
    }

    /** URL publique de l'image (null si aucune image). */
    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }
}
