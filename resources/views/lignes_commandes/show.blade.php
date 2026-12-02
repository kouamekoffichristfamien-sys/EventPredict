@extends('layouts.app')

@section('title', 'Détail de la ligne #' . $ligne->id_ligne . ' - EventPredict')

@section('header')
    <div>
        <p class="mb-1 text-sm font-semibold text-brand-600">DÉTAILS</p>
        <h1 class="text-2xl font-extrabold text-slate-900 md:text-3xl">
            Ligne de commande #{{ $ligne->id_ligne }}
        </h1>
        <p class="mt-1 text-sm text-slate-500">
            Informations sur la catégorie et les billets commandés.
        </p>
    </div>
@endsection

@section('content')
@php
    $categorie = $ligne->categorieBillet;
    $libelle = $categorie->libelle_categorie
        ?? $categorie->nom_categorie
        ?? 'Catégorie indisponible';

    $prixUnitaire = (float) $ligne->prix_unitaire;
    $quantite = (int) $ligne->quantite;
    $sousTotal = $prixUnitaire * $quantite;
@endphp

<div class="mx-auto max-w-4xl space-y-6">

    <div class="overflow-hidden rounded-3xl bg-gradient-to-r from-brand-900 via-brand-800 to-fuchsia-900 p-6 text-white shadow-lg md:p-8">
        <div class="flex items-start gap-4">
            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-white/10">
                <i class="fa-solid fa-ticket text-2xl"></i>
            </div>

            <div class="min-w-0">
                <p class="text-sm font-semibold text-purple-200">CATÉGORIE DE BILLET</p>
                <h2 class="mt-1 break-words text-2xl font-extrabold">
                    {{ $libelle }}
                </h2>
                <p class="mt-2 text-sm text-purple-100">
                    Ligne #{{ $ligne->id_ligne }}
                    · Commande #{{ $ligne->commande->id_commande ?? '—' }}
                </p>
            </div>
        </div>

        <div class="mt-7 border-t border-white/15 pt-6">
            <p class="text-sm text-purple-200">Sous-total de cette ligne</p>
            <p class="mt-1 text-4xl font-extrabold">
                {{ number_format($sousTotal, 0, ',', ' ') }}
                <span class="text-lg font-semibold text-purple-200">FCFA</span>
            </p>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="mb-5 flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-purple-50 text-brand-600">
                    <i class="fa-solid fa-circle-info text-lg"></i>
                </div>
                <div>
                    <h2 class="font-bold text-slate-900">Informations générales</h2>
                    <p class="text-xs text-slate-500">Identification de la ligne</p>
                </div>
            </div>

            <dl class="divide-y divide-slate-100">
                <div class="flex items-center justify-between gap-4 py-4">
                    <dt class="text-sm text-slate-500">Identifiant</dt>
                    <dd class="font-bold text-slate-900">#{{ $ligne->id_ligne }}</dd>
                </div>

                <div class="flex items-center justify-between gap-4 py-4">
                    <dt class="text-sm text-slate-500">Commande</dt>
                    <dd class="font-bold text-slate-900">
                        #{{ $ligne->commande->id_commande ?? '—' }}
                    </dd>
                </div>

                <div class="flex items-center justify-between gap-4 py-4">
                    <dt class="text-sm text-slate-500">Catégorie</dt>
                    <dd class="text-right text-sm font-semibold text-slate-900">
                        {{ $libelle }}
                    </dd>
                </div>
            </dl>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="mb-5 flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                    <i class="fa-solid fa-calculator text-lg"></i>
                </div>
                <div>
                    <h2 class="font-bold text-slate-900">Calcul du montant</h2>
                    <p class="text-xs text-slate-500">Détail des tarifs</p>
                </div>
            </div>

            <dl class="space-y-4">
                <div class="flex items-center justify-between gap-4">
                    <dt class="text-sm text-slate-500">Quantité</dt>
                    <dd class="rounded-lg bg-slate-100 px-3 py-1.5 text-sm font-bold text-slate-800">
                        {{ $quantite }} billet(s)
                    </dd>
                </div>

                <div class="flex items-center justify-between gap-4">
                    <dt class="text-sm text-slate-500">Prix unitaire</dt>
                    <dd class="text-sm font-semibold text-slate-900">
                        {{ number_format($prixUnitaire, 0, ',', ' ') }} FCFA
                    </dd>
                </div>

                <div class="border-t border-slate-100 pt-4">
                    <div class="flex items-center justify-between gap-4">
                        <dt class="text-sm font-bold text-slate-700">Sous-total</dt>
                        <dd class="text-xl font-extrabold text-brand-700">
                            {{ number_format($sousTotal, 0, ',', ' ') }} FCFA
                        </dd>
                    </div>

                    <p class="mt-2 text-xs text-slate-500">
                        {{ $quantite }} × {{ number_format($prixUnitaire, 0, ',', ' ') }} FCFA
                    </p>
                </div>
            </dl>
        </div>
    </div>

    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-between">
        <a href="{{ route('lignes-commandes.index') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl
                  border border-slate-300 bg-white px-5 py-3 text-sm
                  font-semibold text-slate-700 transition hover:bg-slate-50">
            <i class="fa-solid fa-arrow-left"></i>
            Retour aux lignes
        </a>

        @if($ligne->commande)
            <a href="{{ route('mes-commandes.show', $ligne->commande->id_commande) }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl
                      bg-brand-600 px-5 py-3 text-sm font-bold text-white
                      transition hover:bg-brand-700">
                <i class="fa-solid fa-receipt"></i>
                Voir la commande
            </a>
        @endif
    </div>

</div>
@endsection
