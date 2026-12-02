@extends('layouts.app')

@section('title', 'Commande #' . $commande->id_commande . ' - EventPredict')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 w-full">
        <div>
            <a href="{{ route('mes-commandes.index') }}"
               class="inline-flex items-center gap-2 text-sm font-semibold
                      text-brand-600 hover:text-brand-800 mb-3 transition">
                <i class="fa-solid fa-arrow-left"></i>
                Retour à mes commandes
            </a>
            <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900">
                Commande #{{ $commande->id_commande }}
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Consultez le détail de votre commande et de son paiement.
            </p>
        </div>

        @php
            $statutCommande = $commande->statut_commande;

            $statutStyles = [
                'en_attente' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
                'payee' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
                'echec' => 'bg-rose-50 text-rose-700 ring-rose-600/20',
                'expiree' => 'bg-slate-100 text-slate-600 ring-slate-500/20',
                'annulee' => 'bg-slate-100 text-slate-600 ring-slate-500/20',
                'partiellement_annulee' => 'bg-orange-50 text-orange-700 ring-orange-600/20',
            ];

            $statutStyle = $statutStyles[$statutCommande]
                ?? 'bg-slate-100 text-slate-600 ring-slate-500/20';
        @endphp

        <span class="inline-flex self-start sm:self-center items-center gap-2
                     rounded-full px-4 py-2 text-sm font-bold ring-1 ring-inset
                     {{ $statutStyle }}">
            <span class="w-2 h-2 rounded-full bg-current"></span>
            {{ ucfirst(str_replace('_', ' ', $statutCommande)) }}
        </span>
    </div>
@endsection

@section('content')
@php
    $montantTotal = (float) $commande->montant_total;

    $statutPaiement = $commande->paiement?->statut_paiement;

    $paiementStyles = [
        'reussi' => 'bg-emerald-50 text-emerald-700',
        'en_attente' => 'bg-amber-50 text-amber-700',
        'echec' => 'bg-rose-50 text-rose-700',
    ];

    $paiementStyle = $paiementStyles[$statutPaiement]
        ?? 'bg-slate-100 text-slate-600';

    $montantCalcule = $commande->lignes->sum(function ($ligne) {
        return (float) $ligne->quantite * (float) $ligne->prix_unitaire;
    });

    $peutPayer = $commande->statut_commande === 'en_attente'
        && $commande->lignes->isNotEmpty()
        && $montantTotal > 0
        && $statutPaiement !== 'reussi';
@endphp

<div class="space-y-6">

    {{-- Montant principal --}}
    <div class="relative overflow-hidden rounded-3xl
                bg-gradient-to-r from-brand-900 via-brand-800 to-fuchsia-900
                p-6 md:p-8 text-white shadow-lg">
        <div class="absolute -right-12 -top-12 w-48 h-48 rounded-full bg-white/5"></div>
        <div class="absolute right-20 -bottom-20 w-40 h-40 rounded-full bg-white/5"></div>

        <div class="relative z-10 flex flex-col md:flex-row md:items-center
                    md:justify-between gap-6">
            <div>
                <p class="text-sm font-medium text-purple-200">MONTANT TOTAL DE LA COMMANDE</p>
                <div class="mt-3 flex flex-wrap items-baseline gap-2">
                    <span class="text-4xl md:text-5xl font-extrabold tracking-tight">
                        {{ number_format($montantTotal, 0, ',', ' ') }}
                    </span>
                    <span class="text-lg font-semibold text-purple-200">FCFA</span>
                </div>
                <p class="mt-3 text-sm text-purple-100">
                    Commande créée le
                    {{ $commande->date_commande
                        ? \Carbon\Carbon::parse($commande->date_commande)->format('d/m/Y à H:i')
                        : 'date non renseignée' }}
                </p>
            </div>

            @if($peutPayer)
                <a href="{{ route('paiements.create', $commande->id_commande) }}"
                   class="inline-flex justify-center items-center gap-2 rounded-xl
                          bg-white px-5 py-3.5 text-sm font-bold text-brand-800
                          shadow-sm hover:bg-purple-50 transition">
                    <i class="fa-solid fa-lock"></i>
                    Procéder au paiement
                </a>
            @elseif($commande->statut_commande === 'payee')
                <div class="inline-flex items-center gap-3 rounded-xl
                            bg-white/10 border border-white/20 px-4 py-3">
                    <i class="fa-solid fa-circle-check text-2xl text-emerald-300"></i>
                    <div>
                        <p class="font-bold">Commande payée</p>
                        <p class="text-xs text-purple-100">Paiement enregistré</p>
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- Informations générales --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <div class="flex items-center gap-3 mb-5">
                <div class="w-11 h-11 rounded-xl bg-purple-50 text-brand-600
                            flex items-center justify-center">
                    <i class="fa-solid fa-receipt text-lg"></i>
                </div>
                <div>
                    <h2 class="font-bold text-slate-900">Informations de la commande</h2>
                    <p class="text-xs text-slate-500">Récapitulatif général</p>
                </div>
            </div>

            <dl class="divide-y divide-slate-100">
                <div class="flex items-start justify-between gap-4 py-3">
                    <dt class="text-sm text-slate-500">Numéro</dt>
                    <dd class="text-sm font-bold text-slate-900">
                        #{{ $commande->id_commande }}
                    </dd>
                </div>

                <div class="flex items-start justify-between gap-4 py-3">
                    <dt class="text-sm text-slate-500">Date de création</dt>
                    <dd class="text-sm font-semibold text-slate-800 text-right">
                        {{ $commande->date_commande
                            ? \Carbon\Carbon::parse($commande->date_commande)->format('d/m/Y à H:i')
                            : 'Non renseignée' }}
                    </dd>
                </div>

                <div class="flex items-start justify-between gap-4 py-3">
                    <dt class="text-sm text-slate-500">Date d'expiration</dt>
                    <dd class="text-sm font-semibold text-slate-800 text-right">
                        {{ $commande->date_expiration
                            ? \Carbon\Carbon::parse($commande->date_expiration)->format('d/m/Y à H:i')
                            : 'Aucune' }}
                    </dd>
                </div>

                <div class="flex items-start justify-between gap-4 py-3">
                    <dt class="text-sm text-slate-500">Nombre de lignes</dt>
                    <dd class="text-sm font-semibold text-slate-800">
                        {{ $commande->lignes->count() }}
                    </dd>
                </div>
            </dl>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <div class="flex items-center gap-3 mb-5">
                <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600
                            flex items-center justify-center">
                    <i class="fa-solid fa-credit-card text-lg"></i>
                </div>
                <div>
                    <h2 class="font-bold text-slate-900">État du paiement</h2>
                    <p class="text-xs text-slate-500">Suivi de la transaction</p>
                </div>
            </div>

            @if($commande->paiement)
                <div class="rounded-xl bg-slate-50 border border-slate-100 p-4 mb-4">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                        Statut du paiement
                    </p>
                    <span class="inline-flex mt-2 rounded-full px-3 py-1.5
                                 text-xs font-bold {{ $paiementStyle }}">
                        {{ ucfirst(str_replace('_', ' ', $statutPaiement)) }}
                    </span>
                </div>

                <dl class="space-y-4">
                    <div>
                        <dt class="text-xs font-semibold text-slate-500 mb-1">
                            Référence de paiement
                        </dt>
                        <dd class="text-sm font-semibold text-slate-800 break-all">
                            {{ $commande->paiement->reference_paiement ?? 'Non disponible' }}
                        </dd>
                    </div>

                    <div>
                        <dt class="text-xs font-semibold text-slate-500 mb-1">
                            Montant du paiement
                        </dt>
                        <dd class="text-lg font-extrabold text-slate-900">
                            {{ number_format((float) $commande->paiement->montant, 0, ',', ' ') }}
                            <span class="text-sm font-semibold text-slate-500">FCFA</span>
                        </dd>
                    </div>

                    <div>
                        <dt class="text-xs font-semibold text-slate-500 mb-1">
                            Mode de paiement
                        </dt>
                        <dd class="text-sm font-semibold text-slate-800">
                            {{ ucfirst(str_replace('_', ' ', $commande->paiement->mode_paiement ?? 'Non renseigné')) }}
                        </dd>
                    </div>
                </dl>
            @else
                <div class="rounded-xl border border-dashed border-slate-300
                            p-6 text-center">
                    <div class="mx-auto w-12 h-12 rounded-full bg-slate-100
                                flex items-center justify-center text-slate-400">
                        <i class="fa-regular fa-credit-card text-xl"></i>
                    </div>
                    <p class="mt-3 font-semibold text-slate-800">
                        Aucun paiement enregistré
                    </p>
                    <p class="mt-1 text-sm text-slate-500">
                        Le paiement sera disponible une fois les billets ajoutés.
                    </p>
                </div>
            @endif
        </div>
    </div>

    {{-- Billets commandés --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 md:px-6 py-5 border-b border-slate-100">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl bg-fuchsia-50 text-fuchsia-600
                            flex items-center justify-center">
                    <i class="fa-solid fa-ticket text-lg"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Billets commandés</h2>
                    <p class="text-sm text-slate-500 mt-1">
                        Détail des catégories et des quantités sélectionnées.
                    </p>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                            Catégorie
                        </th>
                        <th class="px-5 py-4 text-center text-xs font-bold uppercase tracking-wider text-slate-500">
                            Quantité
                        </th>
                        <th class="px-5 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">
                            Prix unitaire
                        </th>
                        <th class="px-5 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">
                            Sous-total
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse($commande->lignes as $ligne)
                        @php
                            $categorie = $ligne->categorieBillet;
                            $libelleCategorie = $categorie->libelle_categorie
                                ?? $categorie->nom_categorie
                                ?? ('Catégorie #' . ($ligne->id_categorie ?? '—'));

                            $sousTotal = (float) $ligne->quantite
                                * (float) $ligne->prix_unitaire;
                        @endphp

                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-purple-50
                                                text-brand-600 flex items-center justify-center shrink-0">
                                        <i class="fa-solid fa-ticket"></i>
                                    </div>
                                    <span class="text-sm font-bold text-slate-900">
                                        {{ $libelleCategorie }}
                                    </span>
                                </div>
                            </td>

                            <td class="px-5 py-4 text-center">
                                <span class="inline-flex items-center justify-center
                                             min-w-9 h-9 rounded-lg bg-slate-100
                                             px-2 text-sm font-bold text-slate-700">
                                    {{ $ligne->quantite }}
                                </span>
                            </td>

                            <td class="px-5 py-4 text-right whitespace-nowrap text-sm text-slate-600">
                                {{ number_format((float) $ligne->prix_unitaire, 0, ',', ' ') }}
                                FCFA
                            </td>

                            <td class="px-5 py-4 text-right whitespace-nowrap
                                       text-sm font-bold text-slate-900">
                                {{ number_format($sousTotal, 0, ',', ' ') }}
                                FCFA
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center">
                                <i class="fa-solid fa-ticket text-3xl text-slate-300"></i>
                                <p class="mt-3 font-semibold text-slate-700">
                                    Aucun billet ajouté
                                </p>
                                <p class="mt-1 text-sm text-slate-500">
                                    Cette commande ne contient pas encore de billets.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

                @if($commande->lignes->isNotEmpty())
                    <tfoot class="bg-slate-50">
                        <tr>
                            <td colspan="3" class="px-5 py-5 text-right
                                                   text-sm font-bold text-slate-700">
                                Total de la commande
                            </td>
                            <td class="px-5 py-5 text-right whitespace-nowrap
                                       text-lg font-extrabold text-brand-700">
                                {{ number_format($montantTotal, 0, ',', ' ') }} FCFA
                            </td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>

    {{-- Actions et avertissements --}}
    @if($commande->lignes->isNotEmpty()
        && abs($montantCalcule - $montantTotal) > 0.01)
        <div class="rounded-xl border border-amber-200 bg-amber-50 p-4">
            <div class="flex items-start gap-3 text-amber-900">
                <i class="fa-solid fa-triangle-exclamation mt-1"></i>
                <div>
                    <p class="font-bold">Vérification du montant nécessaire</p>
                    <p class="mt-1 text-sm">
                        Le total de la commande ne correspond pas à la somme des lignes.
                        Le paiement doit être vérifié avant confirmation.
                    </p>
                </div>
            </div>
        </div>
    @endif

    <div class="flex flex-col-reverse sm:flex-row sm:items-center
                sm:justify-between gap-3">
        <a href="{{ route('mes-commandes.index') }}"
           class="inline-flex justify-center items-center gap-2 rounded-xl
                  border border-slate-300 bg-white px-5 py-3 text-sm
                  font-semibold text-slate-700 hover:bg-slate-50 transition">
            <i class="fa-solid fa-arrow-left"></i>
            Retour à mes commandes
        </a>

        @if($peutPayer)
            <a href="{{ route('paiements.create', $commande->id_commande) }}"
               class="inline-flex justify-center items-center gap-2 rounded-xl
                      bg-emerald-600 px-5 py-3 text-sm font-bold text-white
                      shadow-sm hover:bg-emerald-700 transition">
                <i class="fa-solid fa-lock"></i>
                Payer {{ number_format($montantTotal, 0, ',', ' ') }} FCFA
            </a>
        @endif
    </div>

</div>
@endsection
