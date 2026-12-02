
@extends('layouts.app')

@section('title', 'Détails de la catégorie - EventPredict')

@section('header')
    <div>
        <div class="flex items-center gap-2 text-sm text-slate-500">
            <a href="{{ route('categories-billets.index') }}" class="hover:text-purple-600">
                Catégories de billets
            </a>
            <i class="fa-solid fa-chevron-right text-xs"></i>
            <span class="text-slate-700">Détails</span>
        </div>

        <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
            Détails de la catégorie
        </h1>
        <p class="mt-1 text-sm text-slate-500">
            Consulte les informations et les caractéristiques du billet.
        </p>
    </div>

    <a
        href="{{ route('categories-billets.index') }}"
        class="inline-flex shrink-0 items-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50"
    >
        <i class="fa-solid fa-arrow-left"></i>
        <span class="hidden sm:inline">Retour à la liste</span>
        <span class="sm:hidden">Retour</span>
    </a>
@endsection

@section('content')
    <div class="mx-auto max-w-4xl space-y-6">

        {{-- Carte principale --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="bg-gradient-to-r from-purple-900 via-purple-800 to-fuchsia-900 px-6 py-8 text-white sm:px-8">
                <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-4">
                        <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-white/10 ring-1 ring-white/20">
                            <i class="fa-solid fa-ticket text-3xl"></i>
                        </div>

                        <div class="min-w-0">
                            <p class="text-sm font-medium text-purple-200">
                                Catégorie #{{ $categorie->id_categorie }}
                            </p>
                            <h2 class="mt-1 break-words text-2xl font-extrabold">
                                {{ $categorie->nom_categorie }}
                            </h2>
                            <p class="mt-1 text-sm text-purple-100">
                                {{ $categorie->evenement?->titre ?? 'Événement indisponible' }}
                            </p>
                        </div>
                    </div>

                    <a
                        href="{{ route('categories-billets.edit', $categorie->id_categorie) }}"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-white px-4 py-3 text-sm font-bold text-purple-800 shadow-sm transition hover:bg-purple-50"
                    >
                        <i class="fa-solid fa-pen-to-square"></i>
                        Modifier
                    </a>
                </div>
            </div>

            {{-- Indicateurs --}}
            <div class="grid grid-cols-1 divide-y divide-slate-100 sm:grid-cols-2 sm:divide-x sm:divide-y-0">
                <div class="p-6 sm:p-8">
                    <div class="flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                            <i class="fa-solid fa-money-bill-wave text-lg"></i>
                        </div>
                        <div>
                            <p class="text-sm text-slate-500">Prix du billet</p>
                            <p class="mt-1 text-2xl font-extrabold text-slate-900">
                                {{ number_format((float) $categorie->prix, 0, ',', ' ') }}
                                <span class="text-sm font-semibold text-slate-500">FCFA</span>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="p-6 sm:p-8">
                    <div class="flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-violet-50 text-violet-600">
                            <i class="fa-solid fa-boxes-stacked text-lg"></i>
                        </div>
                        <div>
                            <p class="text-sm text-slate-500">Quantité totale</p>
                            <p class="mt-1 text-2xl font-extrabold text-slate-900">
                                {{ number_format((int) $categorie->quantite_totale, 0, ',', ' ') }}
                                <span class="text-sm font-semibold text-slate-500">billets</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Informations complémentaires --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-6 py-5 sm:px-8">
                <h2 class="font-bold text-slate-900">Informations complémentaires</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Détails enregistrés pour cette catégorie.
                </p>
            </div>

            <dl class="divide-y divide-slate-100 px-6 sm:px-8">

                <div class="grid grid-cols-1 gap-2 py-5 sm:grid-cols-3 sm:gap-4">
                    <dt class="text-sm font-semibold text-slate-500">Identifiant</dt>
                    <dd class="text-sm font-medium text-slate-900 sm:col-span-2">
                        #{{ $categorie->id_categorie }}
                    </dd>
                </div>

                <div class="grid grid-cols-1 gap-2 py-5 sm:grid-cols-3 sm:gap-4">
                    <dt class="text-sm font-semibold text-slate-500">Événement associé</dt>
                    <dd class="text-sm font-medium text-slate-900 sm:col-span-2">
                        {{ $categorie->evenement?->titre ?? 'Événement indisponible' }}
                    </dd>
                </div>

                <div class="grid grid-cols-1 gap-2 py-5 sm:grid-cols-3 sm:gap-4">
                    <dt class="text-sm font-semibold text-slate-500">Description</dt>
                    <dd class="whitespace-pre-line break-words text-sm leading-6 text-slate-700 sm:col-span-2">
                        {{ $categorie->description ?: 'Aucune description renseignée.' }}
                    </dd>
                </div>

                <div class="grid grid-cols-1 gap-2 py-5 sm:grid-cols-3 sm:gap-4">
                    <dt class="text-sm font-semibold text-slate-500">Prix unitaire</dt>
                    <dd class="text-sm font-semibold text-slate-900 sm:col-span-2">
                        {{ number_format((float) $categorie->prix, 0, ',', ' ') }} FCFA
                    </dd>
                </div>

                <div class="grid grid-cols-1 gap-2 py-5 sm:grid-cols-3 sm:gap-4">
                    <dt class="text-sm font-semibold text-slate-500">Quantité totale</dt>
                    <dd class="text-sm font-medium text-slate-900 sm:col-span-2">
                        {{ number_format((int) $categorie->quantite_totale, 0, ',', ' ') }} billets
                    </dd>
                </div>

                <div class="grid grid-cols-1 gap-2 py-5 sm:grid-cols-3 sm:gap-4">
                    <dt class="text-sm font-semibold text-slate-500">Date de création</dt>
                    <dd class="text-sm font-medium text-slate-900 sm:col-span-2">
                        {{ $categorie->date_creation
                            ? \Carbon\Carbon::parse($categorie->date_creation)->format('d/m/Y à H:i')
                            : 'Non renseignée' }}
                    </dd>
                </div>

            </dl>
        </div>

        <div class="flex justify-end">
            <a
                href="{{ route('categories-billets.index') }}"
                class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50"
            >
                <i class="fa-solid fa-arrow-left"></i>
                Retour à la liste
            </a>
        </div>
    </div>
@endsection
