{{-- resources/views/commandes/show.blade.php --}}

@extends('layouts.app')

@section('title', 'Commande #' . $commande->id_commande . ' - EventPredict')

@section('header')
    <div>
        <p class="mb-1 text-sm font-bold uppercase tracking-wider text-brand-600">
            Administration
        </p>
        <h1 class="text-2xl font-extrabold text-slate-900 md:text-3xl">
            Commande #{{ $commande->id_commande }}
        </h1>
        <p class="mt-1 text-sm text-slate-500">
            Détail de la commande et suivi de son paiement.
        </p>
    </div>
@endsection

@section('content')

@php
    $statuts = [
        'en_attente' => ['En attente', 'bg-amber-50 text-amber-700 ring-amber-200', 'fa-clock'],
        'payee' => ['Payée', 'bg-emerald-50 text-emerald-700 ring-emerald-200', 'fa-circle-check'],
        'echec' => ['Échec', 'bg-rose-50 text-rose-700 ring-rose-200', 'fa-circle-xmark'],
        'expiree' => ['Expirée', 'bg-slate-100 text-slate-700 ring-slate-200', 'fa-calendar-xmark'],
        'annulee' => ['Annulée', 'bg-rose-50 text-rose-700 ring-rose-200', 'fa-ban'],
        'partiellement_annulee' => ['Partiellement annulée', 'bg-orange-50 text-orange-700 ring-orange-200', 'fa-circle-exclamation'],
    ];

    $statut = $statuts[$commande->statut_commande]
        ?? [ucfirst(str_replace('_', ' ', $commande->statut_commande)), 'bg-slate-100 text-slate-700 ring-slate-200', 'fa-circle-info'];

    $total = (float) $commande->montant_total;
@endphp

<div class="space-y-6">

    {{-- Résumé de la commande --}}
    <div class="overflow-hidden rounded-3xl bg-gradient-to-r from-brand-900 via-brand-800 to-fuchsia-900 p-6 text-white shadow-lg md:p-8">

        <div class="flex flex-col gap-6 md:flex-row md:items-start md:justify-between">

            <div class="flex items-center gap-4">
                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-white/10">
                    <i class="fa-solid fa-receipt text-2xl"></i>
                </div>

                <div>
                    <p class="text-sm font-semibold text-purple-200">
                        COMMANDE #{{ $commande->id_commande }}
                    </p>
                    <h2 class="mt-1 text-2xl font-extrabold md:text-3xl">
                        {{ number_format($total, 0, ',', ' ') }} FCFA
                    </h2>
                    <p class="mt-2 text-sm text-purple-100">
                        {{ $commande->date_commande
                            ? \Illuminate\Support\Carbon::parse($commande->date_commande)->format('d/m/Y à H:i')
                            : 'Date indisponible' }}
                    </p>
                </div>
            </div>

            <span class="inline-flex w-fit items-center gap-2 rounded-full px-4 py-2 text-sm font-bold ring-1 ring-inset {{ $statut[1] }}">
                <i class="fa-solid {{ $statut[2] }}"></i>
                {{ $statut[0] }}
            </span>

        </div>

        <div class="mt-7 grid grid-cols-1 gap-4 border-t border-white/15 pt-6 sm:grid-cols-3">

            <div>
                <p class="text-sm text-purple-200">Client</p>
                <p class="mt-1 font-bold">
                    {{ $commande->client->nom ?? '' }}
                    {{ $commande->client->prenom ?? '' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-purple-200">Nombre de lignes</p>
                <p class="mt-1 font-bold">
                    {{ $commande->lignes->count() }} ligne(s)
                </p>
            </div>

            <div>
                <p class="text-sm text-purple-200">Expiration</p>
                <p class="mt-1 font-bold">
                    {{ $commande->date_expiration
                        ? \Illuminate\Support\Carbon::parse($commande->date_expiration)->format('d/m/Y à H:i')
                        : 'Non définie' }}
                </p>
            </div>

        </div>
    </div>

    {{-- Informations client --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

            <div class="mb-5 flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-purple-50 text-brand-600">
                    <i class="fa-solid fa-user text-lg"></i>
                </div>
                <div>
                    <h2 class="font-extrabold text-slate-900">Informations du client</h2>
                    <p class="text-xs text-slate-500">Compte associé à la commande</p>
                </div>
            </div>

            <dl class="divide-y divide-slate-100">

                <div class="flex items-center justify-between gap-4 py-4">
                    <dt class="text-sm text-slate-500">Nom complet</dt>
                    <dd class="text-right text-sm font-bold text-slate-900">
                        {{ $commande->client->nom ?? '' }}
                        {{ $commande->client->prenom ?? '' }}
                        @if(!$commande->client)
                            Client indisponible
                        @endif
                    </dd>
                </div>

                <div class="flex items-center justify-between gap-4 py-4">
                    <dt class="text-sm text-slate-500">E-mail</dt>
                    <dd class="break-all text-right text-sm font-medium text-slate-800">
                        {{ $commande->client->email ?? 'Non disponible' }}
                    </dd>
                </div>

                <div class="flex items-center justify-between gap-4 py-4">
                    <dt class="text-sm text-slate-500">Identifiant commande</dt>
                    <dd class="font-bold text-slate-900">
                        #{{ $commande->id_commande }}
                    </dd>
                </div>

            </dl>
        </div>

        {{-- Paiement --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

            <div class="mb-5 flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                    <i class="fa-solid fa-credit-card text-lg"></i>
                </div>
                <div>
                    <h2 class="font-extrabold text-slate-900">Informations du paiement</h2>
                    <p class="text-xs text-slate-500">État de la transaction</p>
                </div>
            </div>

            @if($commande->paiement)

                <dl class="divide-y divide-slate-100">

                    <div class="flex items-center justify-between gap-4 py-4">
                        <dt class="text-sm text-slate-500">Statut</dt>
                        <dd class="text-right text-sm font-bold text-slate-900">
                            {{ ucfirst(str_replace('_', ' ', $commande->paiement->statut_paiement ?? 'inconnu')) }}
                        </dd>
                    </div>

                    <div class="flex items-center justify-between gap-4 py-4">
                        <dt class="text-sm text-slate-500">Mode</dt>
                        <dd class="text-right text-sm font-semibold text-slate-900">
                            {{ $commande->paiement->mode_paiement ?? 'Non renseigné' }}
                        </dd>
                    </div>

                    <div class="flex items-center justify-between gap-4 py-4">
                        <dt class="text-sm text-slate-500">Référence</dt>
                        <dd class="max-w-[60%] break-all text-right text-sm font-semibold text-slate-900">
                            {{ $commande->paiement->reference_paiement ?? 'Non disponible' }}
                        </dd>
                    </div>

                </dl>

            @else

                <div class="rounded-xl border border-amber-200 bg-amber-50 p-5">
                    <div class="flex items-start gap-3">
                        <i class="fa-solid fa-clock mt-1 text-amber-600"></i>
                        <div>
                            <p class="font-bold text-amber-900">
                                Aucun paiement enregistré
                            </p>
                            <p class="mt-1 text-sm leading-6 text-amber-800">
                                Aucun paiement n'est associé à cette commande pour le moment.
                            </p>
                        </div>
                    </div>
                </div>

            @endif

        </div>
    </div>

    {{-- Lignes de commande --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="flex items-center gap-3 border-b border-slate-100 px-5 py-5 md:px-6">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-fuchsia-50 text-fuchsia-600">
                <i class="fa-solid fa-ticket text-lg"></i>
            </div>

            <div>
                <h2 class="font-extrabold text-slate-900">Lignes de commande</h2>
                <p class="text-sm text-slate-500">
                    Détail des catégories de billets commandées.
                </p>
            </div>
        </div>

        @if($commande->lignes->isEmpty())

            <div class="px-6 py-12 text-center">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-500">
                    <i class="fa-solid fa-ticket text-xl"></i>
                </div>

                <h3 class="mt-4 font-bold text-slate-900">
                    Aucun billet ajouté
                </h3>

                <p class="mt-2 text-sm text-slate-500">
                    Cette commande ne contient encore aucune ligne.
                </p>
            </div>

        @else

            <div class="overflow-x-auto">
                <table class="w-full min-w-[700px] text-left text-sm">

                    <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-5 py-4 font-bold">Catégorie</th>
                            <th class="px-5 py-4 text-center font-bold">Quantité</th>
                            <th class="px-5 py-4 text-right font-bold">Prix unitaire</th>
                            <th class="px-5 py-4 text-right font-bold">Sous-total</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @foreach($commande->lignes as $ligne)

                            @php
                                $libelle = $ligne->categorieBillet->libelle_categorie
                                    ?? $ligne->categorieBillet->nom_categorie
                                    ?? 'Catégorie #' . $ligne->id_categorie;

                                $quantite = (int) $ligne->quantite;
                                $prixUnitaire = (float) $ligne->prix_unitaire;
                                $sousTotal = $quantite * $prixUnitaire;
                            @endphp

                            <tr class="hover:bg-slate-50/80">

                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-purple-50 text-brand-600">
                                            <i class="fa-solid fa-ticket"></i>
                                        </div>

                                        <div>
                                            <p class="font-bold text-slate-800">
                                                {{ $libelle }}
                                            </p>
                                            <p class="mt-1 text-xs text-slate-400">
                                                Ligne #{{ $ligne->id_ligne }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-5 py-4 text-center">
                                    <span class="inline-flex min-w-10 items-center justify-center rounded-lg bg-slate-100 px-3 py-2 font-bold text-slate-800">
                                        {{ $quantite }}
                                    </span>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-right font-medium text-slate-700">
                                    {{ number_format($prixUnitaire, 0, ',', ' ') }} FCFA
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-right font-extrabold text-slate-900">
                                    {{ number_format($sousTotal, 0, ',', ' ') }} FCFA
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                    <tfoot>
                        <tr class="bg-purple-50/70">
                            <td colspan="3" class="px-5 py-5 text-right font-bold text-slate-700">
                                Montant total de la commande
                            </td>
                            <td class="whitespace-nowrap px-5 py-5 text-right text-lg font-extrabold text-brand-700">
                                {{ number_format($total, 0, ',', ' ') }} FCFA
                            </td>
                        </tr>
                    </tfoot>

                </table>
            </div>

        @endif

    </div>

    {{-- Actions --}}
    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-between">

        <a href="{{ route('commandes.index') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
            <i class="fa-solid fa-arrow-left"></i>
            Retour à la liste
        </a>

        <!--<a href="{{ route('commandes.edit', $commande->id_commande) }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-brand-700">
            <i class="fa-solid fa-pen-to-square"></i>
            Modifier la commande
        </a>-->

    </div>

</div>

@endsection

