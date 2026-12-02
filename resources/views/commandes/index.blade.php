{{-- resources/views/commandes/index.blade.php --}}

@extends('layouts.app')

@section('title', 'Gestion des commandes - EventPredict')

@section('header')
    <div>
        <p class="mb-1 text-sm font-bold uppercase tracking-wider text-brand-600">
            Administration
        </p>
        <h1 class="text-2xl font-extrabold text-slate-900 md:text-3xl">
            Gestion des commandes
        </h1>
        <p class="mt-1 text-sm text-slate-500">
            Consultez et gérez les commandes des clients.
        </p>
    </div>
@endsection

@section('content')

<div class="space-y-6">

    {{-- Actions principales --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm text-slate-500">
                Suivi des commandes enregistrées dans EventPredict.
            </p>
            <p class="mt-1 text-sm font-semibold text-slate-700">
                {{ $commandes->total() }} commande(s) au total
            </p>
        </div>

        <!--<a href="{{ route('commandes.create') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-600 px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-brand-700 hover:shadow-md">
            <i class="fa-solid fa-plus"></i>
            Nouvelle commande
        </a>-->
    </div>

    {{-- Indicateur global --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-purple-50 text-brand-600">
                    <i class="fa-solid fa-receipt text-xl"></i>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Commandes sur cette page</p>
                    <p class="text-2xl font-extrabold text-slate-900">
                        {{ $commandes->count() }}
                    </p>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-fuchsia-50 text-fuchsia-600">
                    <i class="fa-solid fa-coins text-xl"></i>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Montant cumulé de cette page</p>
                    <p class="text-2xl font-extrabold text-slate-900">
                        {{ number_format((float) $commandes->getCollection()->sum('montant_total'), 0, ',', ' ') }}
                        <span class="text-sm font-semibold text-slate-500">FCFA</span>
                    </p>
                </div>
            </div>
        </div>

    </div>

    {{-- Tableau --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-100 px-5 py-5 md:px-6">
            <h2 class="font-extrabold text-slate-900">Liste des commandes</h2>
            <p class="mt-1 text-sm text-slate-500">
                Les commandes les plus récentes sont affichées en premier.
            </p>
        </div>

        @if($commandes->isEmpty())

            <div class="px-6 py-16 text-center">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-purple-50 text-brand-500">
                    <i class="fa-solid fa-cart-shopping text-2xl"></i>
                </div>

                <h3 class="mt-5 text-lg font-bold text-slate-900">
                    Aucune commande trouvée
                </h3>

                <p class="mt-2 text-sm text-slate-500">
                    Créez une commande pour commencer à utiliser cette section.
                </p>

                <a href="{{ route('commandes.create') }}"
                   class="mt-6 inline-flex items-center gap-2 rounded-xl bg-brand-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-brand-700">
                    <i class="fa-solid fa-plus"></i>
                    Créer une commande
                </a>
            </div>

        @else

            <div class="overflow-x-auto">
                <table class="w-full min-w-[1000px] text-left text-sm">

                    <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-5 py-4 font-bold">Commande</th>
                            <th class="px-5 py-4 font-bold">Client</th>
                            <th class="px-5 py-4 font-bold">Date</th>
                            <th class="px-5 py-4 font-bold">Montant</th>
                            <th class="px-5 py-4 font-bold">Statut</th>
                            <th class="px-5 py-4 text-right font-bold">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @foreach($commandes as $commande)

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
                            @endphp

                            <tr class="transition hover:bg-slate-50/80">

                                <td class="whitespace-nowrap px-5 py-4">
                                    <span class="font-extrabold text-slate-900">
                                        #{{ $commande->id_commande }}
                                    </span>
                                    <p class="mt-1 text-xs text-slate-400">
                                        {{ $commande->lignes->count() }} ligne(s)
                                    </p>
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-purple-50 font-bold text-brand-700">
                                            <i class="fa-solid fa-user"></i>
                                        </div>

                                        <div class="min-w-0">
                                            <p class="font-semibold text-slate-800">
                                                {{ $commande->client->nom ?? '' }}
                                                {{ $commande->client->prenom ?? '' }}
                                            </p>
                                            <p class="max-w-[220px] truncate text-xs text-slate-500">
                                                {{ $commande->client->email ?? 'E-mail indisponible' }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4">
                                    @if($commande->date_commande)
                                        <p class="font-medium text-slate-700">
                                            {{ \Illuminate\Support\Carbon::parse($commande->date_commande)->format('d/m/Y') }}
                                        </p>
                                        <p class="mt-1 text-xs text-slate-500">
                                            {{ \Illuminate\Support\Carbon::parse($commande->date_commande)->format('H:i') }}
                                        </p>
                                    @else
                                        <span class="text-slate-400">—</span>
                                    @endif
                                </td>

                                <td class="whitespace-nowrap px-5 py-4">
                                    <p class="font-extrabold text-slate-900">
                                        {{ number_format((float) $commande->montant_total, 0, ',', ' ') }}
                                    </p>
                                    <p class="text-xs text-slate-500">FCFA</p>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4">
                                    <span class="inline-flex items-center gap-2 rounded-full px-3 py-1.5 text-xs font-bold ring-1 ring-inset {{ $statut[1] }}">
                                        <i class="fa-solid {{ $statut[2] }}"></i>
                                        {{ $statut[0] }}
                                    </span>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4">
                                    <div class="flex items-center justify-end gap-2">

                                        <a href="{{ route('commandes.show', $commande->id_commande) }}"
                                           title="Voir les détails"
                                           aria-label="Voir les détails de la commande {{ $commande->id_commande }}"
                                           class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 transition hover:border-brand-200 hover:bg-brand-50 hover:text-brand-700">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>

                                        <!--<a href="{{ route('commandes.edit', $commande->id_commande) }}"
                                           title="Modifier"
                                           aria-label="Modifier la commande {{ $commande->id_commande }}"
                                           class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-amber-200 bg-amber-50 text-amber-700 transition hover:bg-amber-100">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>-->

                                        @if(!$commande->lignes->isNotEmpty() && !$commande->paiement)
                                            <form action="{{ route('commandes.destroy', $commande->id_commande) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Confirmer la suppression de cette commande vide ?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        title="Supprimer"
                                                        aria-label="Supprimer la commande {{ $commande->id_commande }}"
                                                        class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-rose-200 bg-rose-50 text-rose-700 transition hover:bg-rose-100">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </form>
                                        @endif

                                    </div>
                                </td>

                            </tr>

                        @endforeach

                    </tbody>
                </table>
            </div>

            <div class="flex flex-col gap-3 border-t border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between md:px-6">
                <p class="text-sm text-slate-500">
                    Affichage de
                    <span class="font-bold text-slate-800">{{ $commandes->firstItem() ?? 0 }}</span>
                    à
                    <span class="font-bold text-slate-800">{{ $commandes->lastItem() ?? 0 }}</span>
                    sur
                    <span class="font-bold text-slate-800">{{ $commandes->total() }}</span>
                    commande(s)
                </p>

                {{ $commandes->links() }}
            </div>

        @endif

    </div>

</div>

@endsection

