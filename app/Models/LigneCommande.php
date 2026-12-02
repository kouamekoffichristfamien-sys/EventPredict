<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LigneCommande extends Model
{
    protected $table = 'ligne_commande';

    protected $primaryKey = 'id_ligne';

    public $timestamps = false;

    protected $fillable = [
        'id_commande',
        'id_categorie',
        'quantite',
        'prix_unitaire',
    ];

    protected function casts(): array
    {
        return [
            'quantite' => 'integer',
            'prix_unitaire' => 'decimal:2',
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

    public function categorieBillet(): BelongsTo
    {
        return $this->belongsTo(
            CategorieBillet::class,
            'id_categorie',
            'id_categorie'
        );
    }

    public function billets(): HasMany
    {
        return $this->hasMany(
            Billet::class,
            'id_ligne',
            'id_ligne'
        );
    }
}
