{{-- resources/views/controles_billets/index.blade.php --}}

@extends('layouts.app')

@section('title', 'Historique des contrôles - EventPredict')

@section('header')
    <div>
        <p class="mb-1 text-sm font-bold uppercase tracking-wider text-brand-600">
            Gestion des accès
        </p>
        <h1 class="text-2xl font-extrabold text-slate-900 md:text-3xl">
            Contrôle des billets
        </h1>
        <p class="mt-1 text-sm text-slate-500">
            Consultez les tentatives de vérification et leurs résultats.
        </p>
    </div>
@endsection

@section('content')

<div class="space-y-6">

    {{-- Barre d'actions --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm text-slate-500">
                Historique des vérifications enregistrées
            </p>
            <p class="mt-1 text-sm font-semibold text-slate-700">
                {{ $controles->total() }} contrôle(s) au total
            </p>
        </div>

        <a href="{{ route('controles-billets.create') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-600 px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-brand-700 hover:shadow-md">
            <i class="fa-solid fa-qrcode"></i>
            Contrôler un billet
        </a>
    </div>

    {{-- Résumé de la page actuelle --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-purple-50 text-brand-600">
                    <i class="fa-solid fa-list-check text-lg"></i>
                </div>
                <div>
                    <p class="text-sm text-slate-500">Contrôles affichés</p>
                    <p class="text-2xl font-extrabold text-slate-900">
                        {{ $controles->count() }}
                    </p>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-emerald-200 bg-white p-5 shadow-sm">
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                    <i class="fa-solid fa-circle-check text-lg"></i>
                </div>
                <div>
                    <p class="text-sm text-slate-500">Acceptés sur cette page</p>
                    <p class="text-2xl font-extrabold text-emerald-700">
                        {{ $controles->getCollection()->where('resultat_controle', 'accepte')->count() }}
                    </p>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-rose-200 bg-white p-5 shadow-sm">
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-rose-50 text-rose-600">
                    <i class="fa-solid fa-circle-xmark text-lg"></i>
                </div>
                <div>
                    <p class="text-sm text-slate-500">Refusés sur cette page</p>
                    <p class="text-2xl font-extrabold text-rose-700">
                        {{ $controles->getCollection()->where('resultat_controle', 'refuse')->count() }}
                    </p>
                </div>
            </div>
        </div>

    </div>

    {{-- Tableau --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-5 md:px-6">
            <div>
                <h2 class="font-extrabold text-slate-900">
                    Historique des vérifications
                </h2>
                <p class="mt-1 text-xs text-slate-500">
                    Les contrôles les plus récents apparaissent en premier.
                </p>
            </div>

            <span class="hidden rounded-lg bg-slate-100 px-3 py-2 text-xs font-semibold text-slate-600 sm:inline-flex">
                <i class="fa-solid fa-clock mr-2"></i>
                Plus récents
            </span>
        </div>

        @if($controles->isEmpty())

            <div class="px-6 py-16 text-center">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-purple-50 text-brand-500">
                    <i class="fa-solid fa-clipboard-list text-2xl"></i>
                </div>

                <h3 class="mt-5 text-lg font-bold text-slate-900">
                    Aucun contrôle enregistré
                </h3>

                <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500">
                    L'historique est vide pour le moment. Effectuez un premier contrôle
                    pour commencer à enregistrer les vérifications de billets.
                </p>

                <a href="{{ route('controles-billets.create') }}"
                   class="mt-6 inline-flex items-center gap-2 rounded-xl bg-brand-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-brand-700">
                    <i class="fa-solid fa-qrcode"></i>
                    Contrôler un billet
                </a>
            </div>

        @else

            <div class="overflow-x-auto">
                <table class="w-full min-w-[950px] text-left text-sm">

                    <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-5 py-4 font-bold">Référence</th>
                            <th class="px-5 py-4 font-bold">Billet</th>
                            <th class="px-5 py-4 font-bold">Agent</th>
                            <th class="px-5 py-4 font-bold">Date et heure</th>
                            <th class="px-5 py-4 font-bold">Résultat</th>
                            <th class="px-5 py-4 font-bold">Commentaire</th>
                            <th class="px-5 py-4 text-right font-bold">Détails</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @foreach($controles as $controle)

                            <tr class="transition hover:bg-slate-50/80">

                                <td class="whitespace-nowrap px-5 py-4">
                                    <span class="font-bold text-slate-900">
                                        #{{ $controle->id_controle }}
                                    </span>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4">
    @if($controle->billet)
        <div class="flex items-center gap-3">
            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-purple-50 text-brand-600">
                <i class="fa-solid fa-ticket"></i>
            </span>
            <div>
                <p class="font-bold text-slate-800">
                    Billet #{{ $controle->billet->id_billet }}
                </p>
                <p class="text-xs text-slate-400">
                    {{ $controle->billet->code_unique }}
                </p>
            </div>
        </div>
    @else
        <div>
            <span class="text-sm font-semibold text-rose-600">
                Billet introuvable
            </span>
            <p class="mt-1 text-xs text-slate-400">
                QR Code non reconnu
            </p>
        </div>
    @endif
</td>

                                <td class="px-5 py-4">
                                    @if($controle->agent)
                                        <div class="flex items-center gap-3">
                                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-fuchsia-50 font-bold text-fuchsia-600">
                                                <i class="fa-solid fa-user"></i>
                                            </span>
                                            <span class="font-medium text-slate-700">
                                                {{ $controle->agent->nom ?? '' }}
                                                {{ $controle->agent->prenom ?? '' }}
                                            </span>
                                        </div>
                                    @else
                                        <span class="text-slate-400">Agent inconnu</span>
                                    @endif
                                </td>

                                <td class="whitespace-nowrap px-5 py-4">
                                    @if($controle->date_controle)
                                        <p class="font-semibold text-slate-700">
                                            {{ \Illuminate\Support\Carbon::parse($controle->date_controle)->format('d/m/Y') }}
                                        </p>
                                        <p class="mt-1 text-xs text-slate-500">
                                            {{ \Illuminate\Support\Carbon::parse($controle->date_controle)->format('H:i:s') }}
                                        </p>
                                    @else
                                        <span class="text-slate-400">—</span>
                                    @endif
                                </td>

                                <td class="whitespace-nowrap px-5 py-4">
                                    @if($controle->resultat_controle === 'accepte')
                                        <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700 ring-1 ring-inset ring-emerald-200">
                                            <i class="fa-solid fa-circle-check"></i>
                                            Accepté
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-2 rounded-full bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-700 ring-1 ring-inset ring-rose-200">
                                            <i class="fa-solid fa-circle-xmark"></i>
                                            Refusé
                                        </span>
                                    @endif
                                </td>

                                <td class="max-w-xs px-5 py-4">
                                    <p class="line-clamp-2 text-sm text-slate-600">
                                        {{ $controle->commentaire ?: 'Aucun commentaire' }}
                                    </p>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-right">
                                    <a
    href="{{ route('controles-billets.show', $controle->id_controle) }}"
    title="Voir le détail"
    aria-label="Voir le détail du contrôle {{ $controle->id_controle }}"
    class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 transition hover:border-brand-200 hover:bg-brand-50 hover:text-brand-700"
>
    <i class="fa-solid fa-eye"></i>
</a>
                                </td>

                            </tr>

                        @endforeach

                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="flex flex-col gap-3 border-t border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between md:px-6">
                <p class="text-sm text-slate-500">
                    Affichage de
                    <span class="font-bold text-slate-800">{{ $controles->firstItem() ?? 0 }}</span>
                    à
                    <span class="font-bold text-slate-800">{{ $controles->lastItem() ?? 0 }}</span>
                    sur
                    <span class="font-bold text-slate-800">{{ $controles->total() }}</span>
                    résultat(s)
                </p>

                <div>
                    {{ $controles->links() }}
                </div>
            </div>

        @endif

    </div>

</div>

@endsection

