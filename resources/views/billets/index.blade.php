
@extends('layouts.app')

@section('title', 'Gestion des billets - EventPredict')

@section('header')
    <div>
        <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
            Gestion des billets
        </h1>
        <p class="mt-1 text-sm text-slate-500">
            Consulte les billets émis et vérifie leur statut.
        </p>
    </div>

    <div class="inline-flex items-center gap-2 rounded-xl border border-purple-200 bg-purple-50 px-4 py-3 text-sm font-semibold text-purple-700">
    <i class="fa-solid fa-circle-info"></i>
    <span>Les billets sont générés après paiement</span>
    </div>

@endsection

@section('content')
    @php
        $couleurs = [
            'valide' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
            'utilise' => 'bg-purple-50 text-purple-700 ring-purple-600/20',
            'annule' => 'bg-rose-50 text-rose-700 ring-rose-600/20',
            'expire' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
        ];
    @endphp

    <div class="space-y-6">

        {{-- Indicateurs de la page --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Billets affichés</p>
                        <p class="mt-2 text-2xl font-extrabold text-slate-900">
                            {{ $billets->count() }}
                        </p>
                        <p class="mt-1 text-xs text-slate-400">Sur cette page</p>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-purple-50 text-purple-600">
                        <i class="fa-solid fa-ticket text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Billets valides</p>
                        <p class="mt-2 text-2xl font-extrabold text-emerald-700">
                            {{ $billets->where('statut_billet', 'valide')->count() }}
                        </p>
                        <p class="mt-1 text-xs text-slate-400">Sur cette page</p>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                        <i class="fa-solid fa-circle-check text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Billets utilisés</p>
                        <p class="mt-2 text-2xl font-extrabold text-purple-700">
                            {{ $billets->where('statut_billet', 'utilise')->count() }}
                        </p>
                        <p class="mt-1 text-xs text-slate-400">Sur cette page</p>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-purple-50 text-purple-600">
                        <i class="fa-solid fa-check-double text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Liste des billets --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-col gap-2 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <div>
                    <h2 class="font-bold text-slate-900">Liste des billets</h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Les billets sont associés à leurs lignes de commande.
                    </p>
                </div>

                <span class="inline-flex w-fit items-center rounded-full bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-600">
                    {{ $billets->total() }} billet(s) au total
                </span>
            </div>

            @if ($billets->isEmpty())
                <div class="px-6 py-16 text-center">
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                        <i class="fa-solid fa-ticket text-2xl"></i>
                    </div>

                    <h3 class="mt-5 text-lg font-bold text-slate-900">
                        Aucun billet enregistré
                    </h3>

                    <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500">
                        Les billets apparaîtront ici lorsqu'ils auront été générés par le processus de commande.
                    </p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[900px] text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-5 py-4 font-semibold">Billet</th>
                                <th class="px-5 py-4 font-semibold">Référence</th>
                                <th class="px-5 py-4 font-semibold">Commande</th>
                                <th class="px-5 py-4 font-semibold">Statut</th>
                                <th class="px-5 py-4 font-semibold">Utilisation</th>
                                <th class="px-5 py-4 text-right font-semibold">Action</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @foreach ($billets as $billet)
                                @php
                                    $statut = $billet->statut_billet ?? 'inconnu';
                                    $couleur = $couleurs[$statut] ?? 'bg-slate-100 text-slate-700 ring-slate-500/20';
                                @endphp

                                <tr class="transition hover:bg-slate-50/80">
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-purple-50 text-purple-600">
                                                <i class="fa-solid fa-ticket"></i>
                                            </div>
                                            <div>
                                                <p class="font-bold text-slate-900">
                                                    #{{ $billet->id_billet }}
                                                </p>
                                                <p class="mt-1 text-xs text-slate-400">
                                                    Billet individuel
                                                </p>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-5 py-4">
                                        <span class="font-mono text-xs font-semibold text-slate-700">
                                            {{ $billet->code_unique }}
                                        </span>
                                    </td>

                                    <td class="px-5 py-4">
                                        @if ($billet->ligneCommande?->commande)
                                            <span class="font-semibold text-slate-800">
                                                #{{ $billet->ligneCommande->commande->id_commande }}
                                            </span>
                                        @else
                                            <span class="text-slate-400">Non associée</span>
                                        @endif
                                    </td>

                                    <td class="px-5 py-4">
                                        <span class="inline-flex items-center gap-2 rounded-full px-3 py-1.5 text-xs font-semibold ring-1 ring-inset {{ $couleur }}">
                                            <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                                            {{ ucfirst($statut) }}
                                        </span>
                                    </td>

                                    <td class="px-5 py-4 text-slate-500">
                                        {{ $billet->date_utilisation
                                            ? \Carbon\Carbon::parse($billet->date_utilisation)->format('d/m/Y H:i')
                                            : 'Non utilisé' }}
                                    </td>

                                    <td class="px-5 py-4">
                                        <div class="flex items-center justify-end gap-2">

    <a
        href="{{ route('billets.show', $billet->id_billet) }}"
        title="Voir les détails"
        aria-label="Voir les détails du billet"
        class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 text-slate-600 transition hover:border-purple-200 hover:bg-purple-50 hover:text-purple-700"
    >
        <i class="fa-solid fa-eye"></i>
    </a>

    @if ($isAdmin)
        <a
            href="{{ route('billets.edit', $billet->id_billet) }}"
            title="Modifier le statut"
            aria-label="Modifier le statut du billet"
            class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 text-slate-600 transition hover:border-amber-200 hover:bg-amber-50 hover:text-amber-700"
        >
            <i class="fa-solid fa-pen"></i>
        </a>
    @endif

</div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-slate-100 px-5 py-4 sm:px-6">
                    {{ $billets->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
