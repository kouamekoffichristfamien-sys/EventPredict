<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable([
    'nom',
    'prenom',
    'email',
    'password',
    'telephone',
    'statut_compte',
    'date_creation',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory */
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $primaryKey = 'id';

    public $timestamps = false;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date_creation' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Événements organisés par cet utilisateur.
     */
    public function evenementsOrganises(): HasMany
    {
        return $this->hasMany(Evenement::class, 'id_organisateur', 'id');
    }

    /**
     * Commandes passées par cet utilisateur.
     */
    public function commandes(): HasMany
    {
        return $this->hasMany(Commande::class, 'id_client', 'id');
    }

    /**
     * Rôles attribués à cet utilisateur.
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(
            Role::class,
            'utilisateur_role',
            'id_utilisateur',
            'id_role',
            'id',
            'id_role'
        )->withPivot('date_attribution');
    }

    /**
     * Affectations de cet utilisateur comme agent.
     */
    public function affectationsAgent(): HasMany
    {
        return $this->hasMany(
            AffectationAgent::class,
            'id_utilisateur',
            'id'
        );
    }

    /**
     * Contrôles de billets effectués par cet utilisateur.
     */
    public function controlesEffectues(): HasMany
    {
        return $this->hasMany(
            ControleBillet::class,
            'id_agent',
            'id'
        );
    }
}
