<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(
        Request $request,
        Closure $next,
        string ...$roles
    ): Response {
        $user = $request->user();

        // L'utilisateur doit être connecté.
        if (!$user) {
            return redirect()->route('login');
        }

        // Vérifier si l'utilisateur possède l'un des rôles autorisés.
        $hasRole = $user->roles()
            ->whereIn('libelle_role', $roles)
            ->exists();

        if (!$hasRole) {
            abort(403, 'Vous n\'êtes pas autorisé à accéder à cette page.');
        }

        return $next($request);
    }
}
