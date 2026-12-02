<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CategorieBillet extends Model
{
    protected $table = 'categorie_billet';

    protected $primaryKey = 'id_categorie';

    public $timestamps = false;

    protected $fillable = [
        'id_evenement',
        'nom_categorie',
        'description',
        'prix',
        'quantite_totale',
        'quantite_reservee',
        'quantite_vendue',
        'date_creation',
    ];

    protected function casts(): array
    {
        return [
            'prix' => 'decimal:2',
            'quantite_totale' => 'integer',
            'quantite_reservee' => 'integer',
            'quantite_vendue' => 'integer',
            'date_creation' => 'datetime',
        ];
    }

    public function evenement(): BelongsTo
    {
        return $this->belongsTo(
            Evenement::class,
            'id_evenement',
            'id_evenement'
        );
    }

    public function lignesCommande(): HasMany
    {
        return $this->hasMany(
            LigneCommande::class,
            'id_categorie',
            'id_categorie'
        );
    }

    public function getQuantiteDisponibleAttribute(): int
    {
        return max(
            0,
            $this->quantite_totale
            - $this->quantite_reservee
            - $this->quantite_vendue
        );
    }
}
