<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }


public function store(Request $request): RedirectResponse
{
    $validated = $request->validate([
        'nom' => [
            'required',
            'string',
            'max:100',
            'regex:/^[\p{L} ]+$/u',
        ],

        'prenom' => [
            'required',
            'string',
            'max:100',
            'regex:/^[\p{L} ]+$/u',
        ],

        'telephone' => [
            'required',
            'string',
            'max:30',
            'unique:users,telephone',
            'regex:/^[0-9+\s().-]+$/',
        ],

        'email' => [
            'required',
            'string',
            'lowercase',
            'email',
            'max:190',
            'unique:users,email',
        ],

        'password' => [
            'required',
            'confirmed',
            Rules\Password::defaults(),
        ],
    ], [
        'nom.regex' => 'Le nom doit contenir uniquement des lettres et des espaces.',
        'prenom.regex' => 'Le prénom doit contenir uniquement des lettres et des espaces.',
        'telephone.unique' => 'Ce numéro de téléphone est déjà utilisé.',
        'telephone.regex' => 'Le numéro de téléphone contient des caractères non autorisés.',
        'email.unique' => 'Cette adresse e-mail est déjà utilisée.',
    ]);

    $roleClient = Role::where('libelle_role', 'client')->first();

    if (!$roleClient) {
        return back()
            ->withInput($request->except('password', 'password_confirmation'))
            ->withErrors([
                'email' => 'Le rôle « client » doit être créé avant l’inscription.',
            ]);
    }

    $user = User::create([
        'nom' => trim($validated['nom']),
        'prenom' => trim($validated['prenom']),
        'telephone' => trim($validated['telephone']),
        'email' => $validated['email'],
        'password' => $validated['password'],
        'statut_compte' => 'actif',
        'date_creation' => now(),
    ]);

    $user->roles()->attach($roleClient->id_role, [
        'date_attribution' => now(),
    ]);

    event(new Registered($user));

    return redirect()
        ->route('login')
        ->with('status', 'Inscription réussie ! Vous pouvez maintenant vous connecter.');
}

}
