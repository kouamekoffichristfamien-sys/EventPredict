@extends('layouts.app')

@section('title', 'Mes commandes - EventPredict')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 w-full">
        <div>
            <p class="text-sm font-semibold text-brand-600 mb-1">ESPACE CLIENT</p>
            <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900">
                Mes commandes
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Consultez vos commandes, vos paiements et vos billets.
            </p>
        </div>

        <a href="{{ route('mes-commandes.create') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl
                  bg-brand-600 px-5 py-3 text-sm font-semibold text-white
                  shadow-sm hover:bg-brand-700 transition">
            <i class="fa-solid fa-plus"></i>
            Nouvelle commande
        </a>
    </div>
@endsection

@section('content')
@php
    $nombreCommandes = $commandes->total();
    $nombreEnAttente = $commandes->getCollection()
        ->where('statut_commande', 'en_attente')->count();
    $nombrePayees = $commandes->getCollection()
        ->where('statut_commande', 'payee')->count();

    $statutStyles = [
        'en_attente' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
        'payee' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
        'echec' => 'bg-rose-50 text-rose-700 ring-rose-600/20',
        'expiree' => 'bg-slate-100 text-slate-600 ring-slate-500/20',
        'annulee' => 'bg-slate-100 text-slate-600 ring-slate-500/20',
        'partiellement_annulee' => 'bg-orange-50 text-orange-700 ring-orange-600/20',
    ];

    $paiementStyles = [
        'reussi' => 'bg-emerald-50 text-emerald-700',
        'en_attente' => 'bg-amber-50 text-amber-700',
        'echec' => 'bg-rose-50 text-rose-700',
    ];
@endphp

<div class="space-y-6">

    {{-- Indicateurs --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Total des commandes</p>
                    <p class="text-3xl font-extrabold text-slate-900 mt-2">
                        {{ $nombreCommandes }}
                    </p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-purple-50 text-brand-600
                            flex items-center justify-center">
                    <i class="fa-solid fa-receipt text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">En attente</p>
                    <p class="text-3xl font-extrabold text-amber-600 mt-2">
                        {{ $nombreEnAttente }}
                    </p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600
                            flex items-center justify-center">
                    <i class="fa-regular fa-clock text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Payées sur cette page</p>
                    <p class="text-3xl font-extrabold text-emerald-600 mt-2">
                        {{ $nombrePayees }}
                    </p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600
                            flex items-center justify-center">
                    <i class="fa-solid fa-circle-check text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Tableau --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 md:px-6 py-5 border-b border-slate-100
                    flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h2 class="text-lg font-bold text-slate-900">Historique des commandes</h2>
                <p class="text-sm text-slate-500 mt-1">
                    {{ $nombreCommandes }} commande(s) enregistrée(s).
                </p>
            </div>
            <span class="text-xs font-medium text-slate-500">
                <i class="fa-solid fa-shield-halved mr-1"></i>
                Vos commandes personnelles
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                            Commande
                        </th>
                        <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                            Date
                        </th>
                        <th class="px-5 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">
                            Montant
                        </th>
                        <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                            Statut
                        </th>
                        <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                            Paiement
                        </th>
                        <th class="px-5 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">
                            Actions
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse($commandes as $commande)
                        @php
                            $statut = $commande->statut_commande;
                            $statutStyle = $statutStyles[$statut]
                                ?? 'bg-slate-100 text-slate-600 ring-slate-500/20';

                            $statutPaiement = $commande->paiement?->statut_paiement;
                            $paiementStyle = $paiementStyles[$statutPaiement]
                                ?? 'bg-slate-100 text-slate-600';
                        @endphp

                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-5 py-4 whitespace-nowrap">
                                <p class="font-bold text-slate-900">
                                    #{{ $commande->id_commande }}
                                </p>
                                <p class="text-xs text-slate-500 mt-1">Commande EventPredict</p>
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap text-sm text-slate-600">
                                {{ $commande->date_commande
                                    ? \Carbon\Carbon::parse($commande->date_commande)->format('d/m/Y à H:i')
                                    : 'Non renseignée' }}
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap text-right">
                                <span class="font-bold text-slate-900">
                                    {{ number_format((float) $commande->montant_total, 0, ',', ' ') }}
                                </span>
                                <span class="text-xs text-slate-500">FCFA</span>
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 rounded-full
                                             px-3 py-1 text-xs font-semibold ring-1 ring-inset {{ $statutStyle }}">
                                    <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                    {{ ucfirst(str_replace('_', ' ', $statut)) }}
                                </span>
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap">
                                @if($commande->paiement)
                                    <span class="inline-flex rounded-full px-3 py-1
                                                 text-xs font-semibold {{ $paiementStyle }}">
                                        {{ ucfirst(str_replace('_', ' ', $statutPaiement)) }}
                                    </span>
                                @else
                                    <span class="text-sm text-slate-400">Non effectué</span>
                                @endif
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap text-right">
                                <div class="flex justify-end items-center gap-2">
                                    <a href="{{ route('mes-commandes.show', $commande->id_commande) }}"
                                       title="Voir les détails"
                                       class="inline-flex items-center justify-center w-9 h-9
                                              rounded-lg border border-slate-200 text-slate-600
                                              hover:text-brand-600 hover:border-brand-200
                                              hover:bg-purple-50 transition">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>

                                    @if($commande->statut_commande === 'en_attente'
                                        && $commande->lignes->isNotEmpty()
                                        && (float) $commande->montant_total > 0
                                        && $commande->paiement?->statut_paiement !== 'reussi')
                                        <a href="{{ route('paiements.create', $commande->id_commande) }}"
                                           class="inline-flex items-center gap-2 rounded-lg
                                                  bg-emerald-600 px-3 py-2 text-xs
                                                  font-bold text-white hover:bg-emerald-700 transition">
                                            <i class="fa-solid fa-lock"></i>
                                            Payer
                                        </a>
                                    @elseif($commande->statut_commande === 'en_attente')
                                        <a href="{{ route('mes-commandes.show', $commande->id_commande) }}"
                                           class="inline-flex items-center gap-1 rounded-lg
                                                  bg-brand-50 px-3 py-2 text-xs font-bold
                                                  text-brand-700 hover:bg-brand-100 transition">
                                            Compléter
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">
                                <div class="mx-auto w-16 h-16 rounded-2xl bg-purple-50
                                            text-brand-600 flex items-center justify-center">
                                    <i class="fa-solid fa-ticket text-2xl"></i>
                                </div>
                                <h3 class="mt-4 text-lg font-bold text-slate-900">
                                    Aucune commande pour le moment
                                </h3>
                                <p class="mt-2 text-sm text-slate-500 max-w-md mx-auto">
                                    Vos commandes apparaîtront ici dès que vous en aurez créé une.
                                </p>
                                <a href="{{ route('mes-commandes.create') }}"
                                   class="inline-flex items-center gap-2 mt-5 rounded-xl
                                          bg-brand-600 px-5 py-3 text-sm font-semibold
                                          text-white hover:bg-brand-700 transition">
                                    <i class="fa-solid fa-plus"></i>
                                    Créer ma commande
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($commandes->hasPages())
            <div class="border-t border-slate-100 px-5 py-4">
                {{ $commandes->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
