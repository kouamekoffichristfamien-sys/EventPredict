<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Billet extends Model
{
    protected $table = 'billet';

    protected $primaryKey = 'id_billet';

    public $timestamps = false;

    protected $fillable = [
        'id_ligne',
        'code_unique',
        'qr_token',
        'date_generation',
        'statut_billet',
        'date_utilisation',
    ];

    protected function casts(): array
    {
        return [
            'date_generation' => 'datetime',
            'date_utilisation' => 'datetime',
        ];
    }

    public function ligneCommande(): BelongsTo
    {
        return $this->belongsTo(
            LigneCommande::class,
            'id_ligne',
            'id_ligne'
        );
    }

    public function controles(): HasMany
    {
        return $this->hasMany(
            ControleBillet::class,
            'id_billet',
            'id_billet'
        );
    }
}
