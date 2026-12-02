@extends('layouts.app')

@section('title', 'Lignes de commande - EventPredict')

@section('header')
    <div>
        <p class="mb-1 text-sm font-semibold text-brand-600">GESTION</p>
        <h1 class="text-2xl font-extrabold text-slate-900 md:text-3xl">
            Lignes de commande
        </h1>
        <p class="mt-1 text-sm text-slate-500">
            Consultez les catégories de billets et les quantités commandées.
        </p>
    </div>
@endsection

@section('content')
<div class="space-y-6">

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <p class="text-sm text-slate-500">Lignes trouvées</p>
                    <p class="mt-2 text-3xl font-extrabold text-slate-900">
                        {{ $items->total() }}
                    </p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-purple-50 text-brand-600">
                    <i class="fa-solid fa-list-check text-xl"></i>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <p class="text-sm text-slate-500">Page actuelle</p>
                    <p class="mt-2 text-3xl font-extrabold text-slate-900">
                        {{ $items->currentPage() }} / {{ max(1, $items->lastPage()) }}
                    </p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-fuchsia-50 text-fuchsia-600">
                    <i class="fa-solid fa-file-lines text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm md:p-6">
        <div class="mb-5">
            <h2 class="text-lg font-bold text-slate-900">
                <i class="fa-solid fa-filter mr-2 text-brand-600"></i>
                Filtrer les lignes
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Retrouvez les lignes associées à une commande précise.
            </p>
        </div>

        <form method="GET" action="{{ route('lignes-commandes.index') }}"
              class="flex flex-col gap-4 sm:flex-row sm:items-end">
            <div class="flex-1">
                <label for="id_commande" class="mb-2 block text-sm font-semibold text-slate-700">
                    Numéro de commande
                </label>
                <input
                    type="number"
                    id="id_commande"
                    name="id_commande"
                    min="1"
                    value="{{ request('id_commande') }}"
                    placeholder="Ex. : 12"
                    class="w-full rounded-xl border border-slate-300 px-4 py-3
                           text-sm outline-none focus:border-brand-500
                           focus:ring-4 focus:ring-brand-100"
                >
            </div>

            <div class="flex flex-col gap-3 sm:flex-row">
                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl
                               bg-brand-600 px-5 py-3 text-sm font-bold text-white
                               transition hover:bg-brand-700">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    Filtrer
                </button>

                <a href="{{ route('lignes-commandes.index') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl
                          border border-slate-300 px-5 py-3 text-sm font-semibold
                          text-slate-700 transition hover:bg-slate-50">
                    <i class="fa-solid fa-rotate-left"></i>
                    Réinitialiser
                </a>
            </div>
        </form>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-5 py-5 md:px-6">
            <h2 class="text-lg font-bold text-slate-900">Résultats</h2>
            <p class="mt-1 text-sm text-slate-500">
                {{ $items->total() }} ligne(s) au total.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Ligne</th>
                        <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Commande</th>
                        <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Catégorie</th>
                        <th class="px-5 py-4 text-center text-xs font-bold uppercase tracking-wider text-slate-500">Quantité</th>
                        <th class="px-5 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">Prix unitaire</th>
                        <th class="px-5 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">Sous-total</th>
                        <th class="px-5 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">Détails</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse($items as $item)
                        @php
                            $categorie = $item->categorieBillet;
                            $libelle = $categorie->libelle_categorie
                                ?? $categorie->nom_categorie
                                ?? 'Catégorie indisponible';

                            $sousTotal = (float) $item->quantite
                                * (float) $item->prix_unitaire;
                        @endphp

                        <tr class="transition hover:bg-slate-50">
                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="font-bold text-slate-900">
                                    #{{ $item->id_ligne }}
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="inline-flex items-center gap-2 rounded-lg bg-purple-50 px-3 py-2 text-sm font-bold text-brand-700">
                                    <i class="fa-solid fa-receipt"></i>
                                    #{{ $item->commande->id_commande ?? '—' }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-fuchsia-50 text-fuchsia-600">
                                        <i class="fa-solid fa-ticket"></i>
                                    </div>
                                    <span class="text-sm font-semibold text-slate-800">
                                        {{ $libelle }}
                                    </span>
                                </div>
                            </td>

                            <td class="px-5 py-4 text-center">
                                <span class="inline-flex h-9 min-w-9 items-center justify-center rounded-lg bg-slate-100 px-2 text-sm font-bold text-slate-700">
                                    {{ $item->quantite }}
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-right text-sm text-slate-600">
                                {{ number_format((float) $item->prix_unitaire, 0, ',', ' ') }} FCFA
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-right text-sm font-extrabold text-slate-900">
                                {{ number_format($sousTotal, 0, ',', ' ') }} FCFA
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-right">
                                <a href="{{ route('lignes-commandes.show', $item->id_ligne) }}"
                                   title="Voir le détail"
                                   class="inline-flex h-9 w-9 items-center justify-center rounded-lg
                                          border border-slate-200 text-slate-600
                                          transition hover:border-brand-200 hover:bg-purple-50 hover:text-brand-600">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-14 text-center">
                                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                                    <i class="fa-solid fa-inbox text-2xl"></i>
                                </div>
                                <p class="mt-4 font-bold text-slate-800">
                                    Aucune ligne de commande trouvée
                                </p>
                                <p class="mt-1 text-sm text-slate-500">
                                    Essayez un autre identifiant de commande ou réinitialisez le filtre.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($items->hasPages())
            <div class="border-t border-slate-100 px-5 py-4">
                {{ $items->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
