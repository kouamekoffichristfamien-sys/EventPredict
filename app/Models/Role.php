<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Role extends Model
{
    protected $table = 'role';

    protected $primaryKey = 'id_role';

    public $timestamps = false;

    protected $fillable = [
        'libelle_role',
        'description',
    ];

    public function utilisateurs(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'utilisateur_role',
            'id_role',
            'id_utilisateur',
            'id_role',
            'id'
        )->withPivot('date_attribution');
    }
}
