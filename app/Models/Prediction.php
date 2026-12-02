<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Prediction extends Model
{
    protected $table = 'prediction';
    protected $primaryKey = 'id_prediction';
    public $timestamps = false;

    protected $fillable = [
        'id_evenement',
        'date_prediction',
        'nombre_estime',
        'valeur_brute',
        'modele_utilise',
        'version_modele',
        'capacite_utilisee',
        'prix_moyen_utilise',
        'jours_promo_utilises',
    ];

    protected function casts(): array
    {
        return [
            'date_prediction' => 'datetime',
            'nombre_estime' => 'integer',
            'valeur_brute' => 'float',
            'capacite_utilisee' => 'integer',
            'prix_moyen_utilise' => 'decimal:2',
            'jours_promo_utilises' => 'integer',
        ];
    }

    public function evenement(): BelongsTo
    {
        return $this->belongsTo(Evenement::class, 'id_evenement', 'id_evenement');
    }
}
