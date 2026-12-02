<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UtilisateurRole extends Model
{
    protected $table = 'utilisateur_role';

    public $timestamps = false;

    protected $fillable = [
        'id_utilisateur',
        'id_role',
        'date_attribution',
    ];

    protected function casts(): array
    {
        return [
            'date_attribution' => 'datetime',
        ];
    }

    public function utilisateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_utilisateur', 'id');
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'id_role', 'id_role');
    }
}
