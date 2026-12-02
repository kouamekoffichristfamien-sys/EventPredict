<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

abstract class Controller
{
    protected function hasRole(string $role): bool
    {
        $user = Auth::user();

        // Un compte désactivé ou suspendu n'a plus aucun droit.
        if ($user === null || $user->statut_compte !== 'actif') {
            return false;
        }

        return $user->roles()
            ->where('libelle_role', $role)->exists();
    }

    protected function requireRole(string ...$roles): void
    {
        abort_unless(Auth::check() && collect($roles)->contains(
            fn ($role) => $this->hasRole($role)
        ), 403, 'Accès non autorisé.');
    }

    protected function isAdmin(): bool
    {
        return $this->hasRole('administrateur');
    }

    protected function isOrganizer(): bool
    {
        return $this->hasRole('organisateur');
    }

    protected function isClient(): bool
    {
        return $this->hasRole('client');
    }

    protected function isAgent(): bool
    {
        return $this->hasRole('agent_controle');
    }

    protected function ownsEvent($event): bool
    {
        return Auth::check()
            && (int) $event->id_organisateur === (int) Auth::id();
    }

    protected function eventIsAssigned($eventId): bool
    {
        return Auth::check() && \App\Models\AffectationAgent::query()
            ->where('id_utilisateur', Auth::id())
            ->where('id_evenement', $eventId)
            ->exists();
    }

    protected function requireEventAccess($event): void
    {
        abort_unless(
            $this->isAdmin()
            || ($this->isOrganizer() && $this->ownsEvent($event))
            || ($this->isAgent() && $this->eventIsAssigned($event->id_evenement)),
            403,
            'Vous n’êtes pas autorisé à accéder à cet événement.'
        );
    }
}
