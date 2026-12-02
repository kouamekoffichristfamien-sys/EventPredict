
@extends('layouts.app')

@section('title', $evenement->titre . ' — EventPredict')

@section('header')
    <div>
        <a href="{{ route('evenements.index') }}" class="text-sm font-semibold text-purple-600 hover:text-purple-800">
            <i class="fa-solid fa-arrow-left mr-2"></i>Retour aux événements
        </a>
        <h1 class="mt-3 text-2xl font-extrabold text-slate-900 sm:text-3xl">
            Détails de l'événement
        </h1>
        <p class="mt-2 text-sm text-slate-500">Consultez toutes les informations relatives à cet événement.</p>
    </div>
@endsection

@section('content')
@php
    $utilisateur = auth()->user();
    $estAdmin = $utilisateur && $utilisateur->roles()->where('libelle_role', 'administrateur')->exists();
    $estOrganisateur = $utilisateur && $utilisateur->roles()->where('libelle_role', 'organisateur')->exists();
    $estProprietaire = $utilisateur && $evenement->id_organisateur == $utilisateur->id;
    $peutModifier = $estAdmin || ($estOrganisateur && $estProprietaire);

    $statutClasses = [
        'publie' => 'bg-emerald-50 text-emerald-700',
        'brouillon' => 'bg-slate-100 text-slate-700',
        'annule' => 'bg-red-50 text-red-700',
        'termine' => 'bg-purple-50 text-purple-700',
    ];
@endphp

<div class="space-y-6">

    @if(session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
            <i class="fa-solid fa-circle-check mr-2"></i>{{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
            <i class="fa-solid fa-circle-exclamation mr-2"></i>{{ session('error') }}
        </div>
    @endif

    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-purple-700 via-purple-600 to-fuchsia-700 p-6 text-white shadow-xl sm:p-9">
        <div class="absolute -right-12 -top-16 h-56 w-56 rounded-full bg-white/10"></div>

        <div class="relative flex flex-col gap-5 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <span class="inline-flex rounded-full bg-white/15 px-3 py-1.5 text-xs font-semibold">
                    <i class="fa-solid fa-calendar-check mr-2"></i>{{ $evenement->type_evenement }}
                </span>
                <h2 class="mt-4 text-2xl font-extrabold sm:text-3xl">{{ $evenement->titre }}</h2>
                <p class="mt-3 flex items-center gap-2 text-sm text-purple-100">
                    <i class="fa-solid fa-location-dot"></i>
                    {{ $evenement->lieu }} — {{ $evenement->ville }}
                </p>
            </div>

            <span class="inline-flex w-fit rounded-full px-4 py-2 text-sm font-bold {{ $statutClasses[$evenement->statut] ?? 'bg-slate-100 text-slate-700' }}">
                {{ ['publie' => 'Publié', 'brouillon' => 'Brouillon', 'annule' => 'Annulé', 'termine' => 'Terminé'][$evenement->statut] ?? $evenement->statut }}
            </span>
        </div>
    </section>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">

        <section class="space-y-6 xl:col-span-2">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-7">
                <h2 class="flex items-center gap-3 text-lg font-bold text-slate-900">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-purple-50 text-purple-600">
                        <i class="fa-solid fa-align-left"></i>
                    </span>
                    Description
                </h2>

                <div class="mt-5 whitespace-pre-line break-words text-sm leading-7 text-slate-600">
                    {{ $evenement->description ?: 'Aucune description disponible pour cet événement.' }}
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-7">
                <h2 class="flex items-center gap-3 text-lg font-bold text-slate-900">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-50 text-violet-600">
                        <i class="fa-regular fa-calendar"></i>
                    </span>
                    Informations pratiques
                </h2>

                <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div class="rounded-xl bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Début</p>
                        <p class="mt-2 font-bold text-slate-900">
                            {{ \Illuminate\Support\Carbon::parse($evenement->date_debut)->format('d/m/Y') }}
                        </p>
                        <p class="mt-1 text-sm text-slate-500">
                            <i class="fa-regular fa-clock mr-1"></i>{{ \Illuminate\Support\Carbon::parse($evenement->date_debut)->format('H:i') }}
                        </p>
                    </div>

                    <div class="rounded-xl bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Fin</p>
                        <p class="mt-2 font-bold text-slate-900">
                            {{ \Illuminate\Support\Carbon::parse($evenement->date_fin)->format('d/m/Y') }}
                        </p>
                        <p class="mt-1 text-sm text-slate-500">
                            <i class="fa-regular fa-clock mr-1"></i>{{ \Illuminate\Support\Carbon::parse($evenement->date_fin)->format('H:i') }}
                        </p>
                    </div>

                    <div class="rounded-xl bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Capacité maximale</p>
                        <p class="mt-2 text-xl font-extrabold text-slate-900">
                            {{ number_format($evenement->capacite, 0, ',', ' ') }}
                        </p>
                        <p class="mt-1 text-sm text-slate-500">Places disponibles au maximum</p>
                    </div>

                    <div class="rounded-xl bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Artiste populaire</p>
                        <p class="mt-3 font-bold {{ $evenement->artiste_populaire ? 'text-emerald-700' : 'text-slate-600' }}">
                            <i class="fa-solid {{ $evenement->artiste_populaire ? 'fa-circle-check' : 'fa-circle-minus' }} mr-2"></i>
                            {{ $evenement->artiste_populaire ? 'Oui' : 'Non' }}
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <aside class="space-y-6">
            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-bold text-slate-900">Organisateur</h2>

                @if($evenement->organisateur)
                    <div class="mt-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-purple-50 text-xl font-extrabold text-purple-700">
                        {{ strtoupper(substr($evenement->organisateur->prenom ?? $evenement->organisateur->nom ?? 'O', 0, 1)) }}
                    </div>
                    <p class="mt-4 font-bold text-slate-900">
                        {{ $evenement->organisateur->nom }} {{ $evenement->organisateur->prenom }}
                    </p>
                    <p class="mt-2 break-all text-sm text-slate-500">
                        <i class="fa-regular fa-envelope mr-2"></i>{{ $evenement->organisateur->email }}
                    </p>
                @else
                    <p class="mt-4 text-sm text-slate-500">Aucun organisateur associé.</p>
                @endif
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-bold text-slate-900">Catégories de billets</h2>

                <div class="mt-4 space-y-3">
                    @forelse($evenement->categoriesBillets as $categorie)
                        <div class="rounded-xl border border-slate-100 bg-slate-50 p-4">
                            <p class="text-sm font-bold text-slate-800">
                                Catégorie #{{ $categorie->id_categorie }} — {{ $categorie->nom_categorie }}
                            </p>
                            <p class="mt-2 text-lg font-extrabold text-purple-700">
                                {{ number_format($categorie->prix, 0, ',', ' ') }} FCFA
                            </p>
                        </div>
                    @empty
                        <p class="text-sm leading-6 text-slate-500">Aucune catégorie de billets n'a été créée.</p>
                    @endforelse
                </div>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="font-bold text-slate-900">Actions</h2>

                @if($peutModifier)
                    <a href="{{ route('evenements.edit', $evenement) }}"
                       class="mt-4 flex w-full items-center justify-center gap-2 rounded-xl bg-purple-600 px-4 py-3 text-sm font-bold text-white transition hover:bg-purple-700">
                        <i class="fa-solid fa-pen-to-square"></i>Modifier l'événement
                    </a>
                @endif

                <a href="{{ route('evenements.index') }}"
                   class="mt-3 flex w-full items-center justify-center gap-2 rounded-xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                    <i class="fa-solid fa-arrow-left"></i>Retour à la liste
                </a>
            </section>
        </aside>
    </div>
</div>
@endsection
