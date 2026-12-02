
@extends('layouts.app')

@section('title', 'Détails utilisateur — EventPredict')

@section('content')
<div class="mx-auto max-w-4xl space-y-7">

    <div class="flex items-center gap-3 text-sm text-slate-500">
        <a href="{{ route('dashboard') }}" class="hover:text-purple-700">Tableau de bord</a>
        <i class="fa-solid fa-chevron-right text-xs"></i>
        <a href="{{ route('utilisateurs.index') }}" class="hover:text-purple-700">Utilisateurs</a>
        <i class="fa-solid fa-chevron-right text-xs"></i>
        <span class="font-semibold text-slate-800">Détails</span>
    </div>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="bg-gradient-to-r from-purple-900 via-purple-800 to-fuchsia-900 px-6 py-8 sm:px-8">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-center">
                <div class="flex h-20 w-20 items-center justify-center rounded-2xl border border-white/20 bg-white/10 text-3xl font-extrabold text-white shadow-lg">
                    {{ mb_strtoupper(mb_substr($utilisateur->prenom ?? $utilisateur->nom ?? '?', 0, 1)) }}
                </div>

                <div class="min-w-0 flex-1">
                    <p class="text-xs font-bold uppercase tracking-widest text-purple-200">
                        Fiche utilisateur
                    </p>
                    <h1 class="mt-2 break-words text-2xl font-extrabold text-white sm:text-3xl">
                        {{ $utilisateur->prenom }} {{ $utilisateur->nom }}
                    </h1>
                    <p class="mt-2 break-all text-sm text-purple-100">
                        {{ $utilisateur->email }}
                    </p>
                </div>

                <a
                    href="{{ route('utilisateurs.edit', $utilisateur->id) }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-white px-4 py-3 text-sm font-bold text-purple-800 transition hover:bg-purple-50"
                >
                    <i class="fa-solid fa-pen-to-square"></i>
                    Modifier
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-0 divide-y divide-slate-100 sm:grid-cols-2 sm:divide-x sm:divide-y-0">
            <div class="p-6">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Identifiant</p>
                <p class="mt-2 text-lg font-bold text-slate-800">#{{ $utilisateur->id }}</p>
            </div>

            <div class="p-6">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Statut du compte</p>
                @php
                    $statut = $utilisateur->statut_compte;
                    $statutStyle = match ($statut) {
                        'actif' => 'bg-emerald-50 text-emerald-700',
                        'inactif' => 'bg-slate-100 text-slate-600',
                        'suspendu' => 'bg-rose-50 text-rose-700',
                        default => 'bg-amber-50 text-amber-700',
                    };
                @endphp
                <span class="mt-2 inline-flex rounded-full px-3 py-1.5 text-xs font-bold {{ $statutStyle }}">
                    {{ ucfirst($statut ?? 'inconnu') }}
                </span>
            </div>
        </div>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <div class="mb-6 flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-purple-50 text-purple-700">
                <i class="fa-solid fa-address-book"></i>
            </div>
            <div>
                <h2 class="font-bold text-slate-800">Coordonnées</h2>
                <p class="text-sm text-slate-500">Informations de contact enregistrées.</p>
            </div>
        </div>

        <dl class="grid grid-cols-1 gap-6 sm:grid-cols-2">
            <div>
                <dt class="text-sm text-slate-500">Nom</dt>
                <dd class="mt-1 font-semibold text-slate-800">{{ $utilisateur->nom ?? '—' }}</dd>
            </div>
            <div>
                <dt class="text-sm text-slate-500">Prénom</dt>
                <dd class="mt-1 font-semibold text-slate-800">{{ $utilisateur->prenom ?? '—' }}</dd>
            </div>
            <div>
                <dt class="text-sm text-slate-500">Adresse e-mail</dt>
                <dd class="mt-1 break-all font-semibold text-slate-800">{{ $utilisateur->email ?? '—' }}</dd>
            </div>
            <div>
                <dt class="text-sm text-slate-500">Téléphone</dt>
                <dd class="mt-1 font-semibold text-slate-800">{{ $utilisateur->telephone ?: 'Non renseigné' }}</dd>
            </div>
        </dl>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <div class="mb-5 flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-50 text-violet-700">
                <i class="fa-solid fa-shield-halved"></i>
            </div>
            <div>
                <h2 class="font-bold text-slate-800">Rôles et autorisations</h2>
                <p class="text-sm text-slate-500">Rôles associés à cet utilisateur.</p>
            </div>
        </div>

        <div class="flex flex-wrap gap-2">
            @forelse($utilisateur->roles as $role)
                <span class="inline-flex items-center gap-2 rounded-full bg-violet-50 px-3 py-2 text-sm font-semibold text-violet-700">
                    <i class="fa-solid fa-shield-halved"></i>
                    {{ $role->libelle_role }}
                </span>
            @empty
                <p class="text-sm text-slate-500">Aucun rôle attribué à cet utilisateur.</p>
            @endforelse
        </div>
    </section>

    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-between">
        <a
            href="{{ route('utilisateurs.index') }}"
            class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50"
        >
            <i class="fa-solid fa-arrow-left"></i>
            Retour à la liste
        </a>

        <a
            href="{{ route('utilisateurs.edit', $utilisateur->id) }}"
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-purple-700 px-5 py-3 text-sm font-bold text-white transition hover:bg-purple-800"
        >
            <i class="fa-solid fa-pen"></i>
            Modifier cet utilisateur
        </a>
    </div>

</div>
@endsection
