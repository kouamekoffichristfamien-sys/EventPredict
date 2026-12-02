
@extends('layouts.app')

@section('title', 'Tableau de bord — EventPredict')

@section('header')
    <div>
        <p class="text-sm font-semibold text-purple-600 mb-1">
            {{ $estClient ?? false ? 'ESPACE CLIENT' : 'ESPACE ADMINISTRATION' }}
        </p>

        <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900">
            Tableau de bord
        </h1>

        <p class="text-sm text-slate-500 mt-2">
            {{ $estClient ?? false
                ? 'Retrouvez les informations essentielles de votre activité.'
                : 'Vue d’ensemble de votre plateforme événementielle.'
            }}
        </p>
    </div>

    <div class="hidden sm:flex items-center gap-2 text-sm text-slate-500">
        <i class="fa-regular fa-calendar"></i>
        {{ now()->translatedFormat('d F Y') }}
    </div>
@endsection

@section('content')

@php
    $estClient = auth()->user()
        ->roles()
        ->where('libelle_role', 'client')
        ->exists();
@endphp

<div class="space-y-8">

    {{-- Bienvenue --}}
    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-purple-700 via-purple-600 to-fuchsia-700 p-6 md:p-9 text-white shadow-xl">

        <div class="absolute -right-12 -top-16 h-56 w-56 rounded-full bg-white/10"></div>
        <div class="absolute right-28 -bottom-24 h-48 w-48 rounded-full bg-white/10"></div>

        <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-6">

            <div>
                <span class="inline-flex items-center gap-2 rounded-full bg-white/15 px-3 py-1.5 text-xs font-semibold">
                    <i class="fa-solid fa-chart-line"></i>
                    {{ $estClient ? 'Espace personnel' : 'Vue générale' }}
                </span>

                <h2 class="mt-4 text-2xl md:text-3xl font-extrabold">
                    Bonjour, {{ auth()->user()->prenom ?? auth()->user()->name ?? 'Utilisateur' }} !
                </h2>

                <p class="mt-2 max-w-xl text-sm md:text-base leading-7 text-purple-100">
                    @if($estClient)
                        Retrouvez vos événements, vos commandes et vos billets depuis votre espace personnel.
                    @else
                        Suivez vos événements, vos commandes et vos paiements depuis un espace unique.
                    @endif
                </p>
            </div>

            <a href="{{ url('/evenements') }}"
               class="inline-flex items-center justify-center gap-3 rounded-xl bg-white px-5 py-3 text-sm font-bold text-purple-700 shadow-lg transition hover:-translate-y-0.5 hover:bg-purple-50">

                <i class="fa-solid fa-calendar-days"></i>

                {{ $estClient ? 'Découvrir les événements' : 'Gérer les événements' }}
            </a>

        </div>
    </section>


    {{-- Statistiques --}}
    <section>

        <div class="mb-4 flex items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold text-slate-900">
                    Indicateurs clés
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    {{ $estClient
                        ? 'Retrouvez les informations essentielles de votre espace.'
                        : 'État actuel de votre plateforme.'
                    }}
                </p>
            </div>

            <span class="hidden sm:inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">
                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                Données actuelles
            </span>
        </div>


        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            {{-- Utilisateurs : visible uniquement pour les non-clients --}}
            @unless($estClient)

                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">

                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500">
                                Utilisateurs
                            </p>

                            <p class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900">
                                {{ number_format($nombreUtilisateurs, 0, ',', ' ') }}
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-purple-50 text-purple-600">
                            <i class="fa-solid fa-users text-xl"></i>
                        </div>
                    </div>

                    <a href="{{ url('/utilisateurs') }}"
                       class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-purple-600 hover:text-purple-800">
                        Voir les utilisateurs
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>

                </article>

            @endunless


            {{-- Événements : visible pour tous --}}
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">

                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">
                            Événements
                        </p>

                        <p class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900">
                            {{ number_format($nombreEvenements, 0, ',', ' ') }}
                        </p>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-violet-50 text-violet-600">
                        <i class="fa-solid fa-calendar-days text-xl"></i>
                    </div>
                </div>

                <a href="{{ url('/evenements') }}"
                   class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-violet-600 hover:text-violet-800">
                    Voir les événements
                    <i class="fa-solid fa-arrow-right text-xs"></i>
                </a>

            </article>


            {{-- Commandes : visible pour tous --}}
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">

                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">
                            Commandes
                        </p>

                        <p class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900">
                            {{ number_format($nombreCommandes, 0, ',', ' ') }}
                        </p>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                        <i class="fa-solid fa-bag-shopping text-xl"></i>
                    </div>
                </div>

                <a href="{{ $estClient ? url('/commandes') : url('/commandes') }}"
                   class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-amber-600 hover:text-amber-800">
                    Voir les commandes
                    <i class="fa-solid fa-arrow-right text-xs"></i>
                </a>

            </article>


            {{-- Billets valides : visible pour tous --}}
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">

                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">
                            Billets valides
                        </p>

                        <p class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900">
                            {{ number_format($nombreBilletsValides, 0, ',', ' ') }}
                        </p>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                        <i class="fa-solid fa-ticket text-xl"></i>
                    </div>
                </div>

                <a href="{{ $estClient ? url('/mes-billets') : url('/billets') }}"
                   class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-emerald-600 hover:text-emerald-800">
                    Voir les billets
                    <i class="fa-solid fa-arrow-right text-xs"></i>
                </a>

            </article>

        </div>
    </section>


    {{-- Paiements : réservé aux non-clients --}}
    @unless($estClient)

        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                <div class="flex items-center gap-4">
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600">
                        <i class="fa-solid fa-wallet text-2xl"></i>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-slate-500">
                            Total des paiements réussis
                        </p>

                        <p class="mt-1 text-2xl font-extrabold text-slate-900">
                            {{ number_format($montantPaiementsReussis, 0, ',', ' ') }}
                            <span class="text-sm font-semibold text-slate-500">FCFA</span>
                        </p>
                    </div>
                </div>

                <span class="inline-flex w-fit items-center gap-2 rounded-full bg-emerald-50 px-3 py-2 text-xs font-bold text-emerald-700">
                    <i class="fa-solid fa-circle-check"></i>
                    Paiements réussis
                </span>

            </div>
        </section>

    @endunless


    {{-- Commandes et événements --}}
    <section class="grid grid-cols-1 gap-6 xl:grid-cols-5">

        {{-- Dernières commandes : réservé aux non-clients --}}
        @unless($estClient)

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm xl:col-span-3">

                <div class="flex items-center justify-between border-b border-slate-100 p-5">
                    <div>
                        <h2 class="font-bold text-slate-900">
                            Dernières commandes
                        </h2>

                        <p class="mt-1 text-xs text-slate-500">
                            Les 5 commandes les plus récentes.
                        </p>
                    </div>

                    <a href="{{ url('/commandes') }}"
                       class="text-sm font-semibold text-purple-600 hover:text-purple-800">
                        Tout voir
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[540px] text-left text-sm">

                        <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                            <tr>
                                <th class="px-5 py-4 font-semibold">Commande</th>
                                <th class="px-5 py-4 font-semibold">Client</th>
                                <th class="px-5 py-4 font-semibold">Date</th>
                                <th class="px-5 py-4 font-semibold">Montant</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">

                            @forelse($dernieresCommandes as $commande)

                                <tr class="transition hover:bg-slate-50">

                                    <td class="px-5 py-4 font-bold text-slate-800">
                                        #{{ $commande->id_commande }}
                                    </td>

                                    <td class="px-5 py-4 text-slate-600">
                                        {{ $commande->client->prenom ?? '' }}
                                        {{ $commande->client->nom ?? 'Client' }}
                                    </td>

                                    <td class="px-5 py-4 whitespace-nowrap text-slate-500">
                                        {{ $commande->date_commande
                                            ? \Illuminate\Support\Carbon::parse($commande->date_commande)->format('d/m/Y')
                                            : '—'
                                        }}
                                    </td>

                                    <td class="px-5 py-4 whitespace-nowrap font-semibold text-slate-800">
                                        {{ number_format($commande->montant_total ?? 0, 0, ',', ' ') }} FCFA
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="4" class="px-5 py-12 text-center">

                                        <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                                            <i class="fa-solid fa-receipt text-xl"></i>
                                        </div>

                                        <p class="font-semibold text-slate-700">
                                            Aucune commande pour le moment
                                        </p>

                                        <p class="mt-1 text-xs text-slate-500">
                                            Les nouvelles commandes apparaîtront ici.
                                        </p>

                                    </td>
                                </tr>

                            @endforelse

                        </tbody>
                    </table>
                </div>
            </div>

        @endunless


        {{-- Prochains événements : visible pour tous --}}
        <div class="rounded-2xl border border-slate-200 bg-white shadow-sm {{ $estClient ? 'xl:col-span-5' : 'xl:col-span-2' }}">

            <div class="flex items-center justify-between border-b border-slate-100 p-5">

                <div>
                    <h2 class="font-bold text-slate-900">
                        Prochains événements
                    </h2>

                    <p class="mt-1 text-xs text-slate-500">
                        Les rendez-vous à venir.
                    </p>
                </div>

                <a href="{{ url('/evenements') }}"
                   class="text-sm font-semibold text-purple-600 hover:text-purple-800">
                    Tout voir
                </a>

            </div>

            <div class="space-y-4 p-5">

                @forelse($prochainsEvenements as $evenement)

                    <article class="flex gap-4 rounded-xl border border-slate-100 p-3 transition hover:border-purple-200 hover:bg-purple-50/40">

                        <div class="flex h-14 w-14 shrink-0 flex-col items-center justify-center rounded-xl bg-purple-50 text-purple-700">

                            <span class="text-lg font-extrabold leading-tight">
                                {{ \Illuminate\Support\Carbon::parse($evenement->date_debut)->format('d') }}
                            </span>

                            <span class="text-[10px] font-bold uppercase">
                                {{ \Illuminate\Support\Carbon::parse($evenement->date_debut)->translatedFormat('M') }}
                            </span>

                        </div>

                        <div class="min-w-0 flex-1">

                            <h3 class="line-clamp-2 font-bold text-slate-800">
                                {{ $evenement->titre ?? $evenement->nom_evenement ?? 'Événement sans titre' }}
                            </h3>

                            <p class="mt-1 text-xs text-slate-500">
                                <i class="fa-solid fa-location-dot mr-1"></i>
                                {{ $evenement->lieu ?? 'Lieu à préciser' }}
                            </p>

                            <p class="mt-1 text-xs font-medium text-purple-600">
                                <i class="fa-regular fa-clock mr-1"></i>
                                {{ \Illuminate\Support\Carbon::parse($evenement->date_debut)->format('H:i') }}
                            </p>

                        </div>
                    </article>

                @empty

                    <div class="py-10 text-center">

                        <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                            <i class="fa-regular fa-calendar-xmark text-xl"></i>
                        </div>

                        <p class="font-semibold text-slate-700">
                            Aucun événement à venir
                        </p>

                        <p class="mt-1 text-xs text-slate-500">
                            Les événements publiés apparaîtront ici.
                        </p>

                    </div>

                @endforelse

                <a href="{{ url('/evenements') }}"
                   class="flex w-full items-center justify-center gap-2 rounded-xl border border-dashed border-purple-300 px-4 py-3 text-sm font-semibold text-purple-700 transition hover:bg-purple-50">

                    <i class="fa-solid fa-plus"></i>
                    Découvrir les événements

                </a>

            </div>
        </div>

    </section>


    {{-- Accès rapides : réservé aux non-clients --}}
    @unless($estClient)

        <section>

            <div class="mb-4">
                <h2 class="text-lg font-bold text-slate-900">
                    Accès rapides
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Accédez rapidement aux fonctionnalités principales.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">

                <a href="{{ url('/evenements') }}"
                   class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:border-purple-200 hover:shadow-lg">

                    <i class="fa-solid fa-calendar-plus text-2xl text-purple-600"></i>

                    <h3 class="mt-4 font-bold text-slate-900">
                        Événements
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        Créer et gérer les événements.
                    </p>

                    <span class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-purple-600">
                        Ouvrir
                        <i class="fa-solid fa-arrow-right text-xs transition group-hover:translate-x-1"></i>
                    </span>

                </a>


                <a href="{{ url('/categories-billets') }}"
                   class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:border-violet-200 hover:shadow-lg">

                    <i class="fa-solid fa-tags text-2xl text-violet-600"></i>

                    <h3 class="mt-4 font-bold text-slate-900">
                        Catégories de billets
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        Organiser les offres de billets.
                    </p>

                    <span class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-violet-600">
                        Ouvrir
                        <i class="fa-solid fa-arrow-right text-xs transition group-hover:translate-x-1"></i>
                    </span>

                </a>


                <a href="{{ url('/commandes') }}"
                   class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:border-amber-200 hover:shadow-lg">

                    <i class="fa-solid fa-cart-shopping text-2xl text-amber-600"></i>

                    <h3 class="mt-4 font-bold text-slate-900">
                        Commandes
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        Consulter les achats des clients.
                    </p>

                    <span class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-amber-600">
                        Ouvrir
                        <i class="fa-solid fa-arrow-right text-xs transition group-hover:translate-x-1"></i>
                    </span>

                </a>


                <a href="{{ url('/predictions') }}"
                   class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:border-emerald-200 hover:shadow-lg">

                    <i class="fa-solid fa-brain text-2xl text-emerald-600"></i>

                    <h3 class="mt-4 font-bold text-slate-900">
                        Prédictions IA
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        Consulter les prévisions événementielles.
                    </p>

                    <span class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-emerald-600">
                        Ouvrir
                        <i class="fa-solid fa-arrow-right text-xs transition group-hover:translate-x-1"></i>
                    </span>

                </a>

            </div>
        </section>

    @endunless

</div>
@endsection
