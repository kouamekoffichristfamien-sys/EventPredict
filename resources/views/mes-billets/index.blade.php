@extends('layouts.app')

@section('title', 'Mes billets - EventPredict')

@section('header')
    <div>
        <p class="mb-1 text-sm font-semibold uppercase tracking-wider text-brand-600">
            ESPACE CLIENT
        </p>
        <h1 class="text-2xl font-extrabold text-slate-900 md:text-3xl">
            Mes billets
        </h1>
        <p class="mt-1 text-sm text-slate-500">
            Retrouvez tous vos billets et consultez leurs informations.
        </p>
    </div>
@endsection

@section('content')
    @php
        $totalBillets = $billets->total();

        $billetsValides = $billets->getCollection()
            ->where('statut_billet', 'valide')
            ->count();

        $billetsUtilises = $billets->getCollection()
            ->where('statut_billet', 'utilise')
            ->count();
    @endphp

    <div class="space-y-6">

        {{-- Statistiques --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Total de mes billets</p>
                        <p class="mt-2 text-3xl font-extrabold text-slate-900">
                            {{ $totalBillets }}
                        </p>
                    </div>
                    <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                        <i class="fa-solid fa-ticket text-xl"></i>
                    </span>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Billets valides sur cette page</p>
                        <p class="mt-2 text-3xl font-extrabold text-emerald-600">
                            {{ $billetsValides }}
                        </p>
                    </div>
                    <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                        <i class="fa-solid fa-circle-check text-xl"></i>
                    </span>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Billets utilisés sur cette page</p>
                        <p class="mt-2 text-3xl font-extrabold text-slate-700">
                            {{ $billetsUtilises }}
                        </p>
                    </div>
                    <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-slate-100 text-slate-600">
                        <i class="fa-solid fa-check-double text-xl"></i>
                    </span>
                </div>
            </div>

        </div>

        {{-- Messages --}}
        @if (session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                <i class="fa-solid fa-circle-check mr-2"></i>
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <i class="fa-solid fa-circle-exclamation mr-2"></i>
                {{ session('error') }}
            </div>
        @endif

        {{-- Liste des billets --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="flex flex-col gap-3 border-b border-slate-100 p-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">
                        Tous mes billets
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        {{ $totalBillets }} billet(s) enregistré(s)
                    </p>
                </div>

                <a href="{{ route('evenements.index') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-700">
                    <i class="fa-solid fa-calendar-plus"></i>
                    Découvrir les événements
                </a>
            </div>

            @forelse ($billets as $billet)
                @php
                    $ligne = $billet->ligneCommande;
                    $commande = $ligne?->commande;
                    $categorie = $ligne?->categorieBillet;
                    $evenement = $categorie?->evenement;

                    $statut = strtolower($billet->statut_billet ?? '');

                    $statutLabel = match ($statut) {
                        'valide' => 'Valide',
                        'utilise' => 'Utilisé',
                        'annule', 'annulé' => 'Annulé',
                        'expire', 'expiré' => 'Expiré',
                        default => ucfirst($statut ?: 'Inconnu'),
                    };

                    $statutClass = match ($statut) {
                        'valide' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
                        'utilise' => 'bg-slate-100 text-slate-700 ring-slate-200',
                        'annule', 'annulé' => 'bg-red-50 text-red-700 ring-red-200',
                        'expire', 'expiré' => 'bg-amber-50 text-amber-700 ring-amber-200',
                        default => 'bg-slate-100 text-slate-600 ring-slate-200',
                    };
                @endphp

                <div class="border-b border-slate-100 p-5 transition hover:bg-slate-50/70 last:border-b-0">
                    <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">

                        {{-- Informations du billet --}}
                        <div class="flex min-w-0 items-start gap-4">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                                <i class="fa-solid fa-ticket text-xl"></i>
                            </div>

                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="font-bold text-slate-900">
                                        {{ $evenement?->titre ?? 'Événement indisponible' }}
                                    </h3>

                                    <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold ring-1 {{ $statutClass }}">
                                        {{ $statutLabel }}
                                    </span>
                                </div>

                                <div class="mt-2 grid grid-cols-1 gap-x-6 gap-y-2 text-sm text-slate-500 sm:grid-cols-2">

                                    <p>
                                        <i class="fa-solid fa-ticket mr-2 w-4 text-slate-400"></i>
                                        Billet #{{ $billet->id_billet }}
                                    </p>

                                    <p>
                                        <i class="fa-solid fa-hashtag mr-2 w-4 text-slate-400"></i>
                                        Référence : {{ $billet->code_unique ?? 'Non disponible' }}
                                    </p>

                                    <p>
                                        <i class="fa-solid fa-layer-group mr-2 w-4 text-slate-400"></i>
                                        Catégorie : {{ $categorie?->nom_categorie ?? $categorie?->libelle_categorie ?? 'Non renseignée' }}
                                    </p>

                                    <p>
                                        <i class="fa-solid fa-calendar mr-2 w-4 text-slate-400"></i>
                                        Début :
                                        {{ $evenement?->date_debut
                                            ? \Carbon\Carbon::parse($evenement->date_debut)->format('d/m/Y à H:i')
                                            : 'Non renseigné' }}
                                    </p>

                                    <p>
                                        <i class="fa-solid fa-receipt mr-2 w-4 text-slate-400"></i>
                                        Commande :
                                        {{ $commande?->id_commande ? '#' . $commande->id_commande : 'Non disponible' }}
                                    </p>

                                    @if ($billet->date_utilisation)
                                        <p>
                                            <i class="fa-solid fa-clock mr-2 w-4 text-slate-400"></i>
                                            Utilisé le :
                                            {{ \Carbon\Carbon::parse($billet->date_utilisation)->format('d/m/Y à H:i') }}
                                        </p>
                                    @endif

                                </div>
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="flex shrink-0 flex-wrap items-center gap-2">

                            <a href="{{ route('mes-billets.show', $billet->id_billet) }}"
                               class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-brand-300 hover:bg-brand-50 hover:text-brand-700">
                                <i class="fa-solid fa-eye"></i>
                                Détails
                            </a>

                            @if ($commande?->statut_commande === 'payee')
                                <a href="{{ route('mes-billets.pdf', $billet->id_billet) }}"
                                   class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-700">
                                    <i class="fa-solid fa-file-pdf"></i>
                                    Télécharger
                                </a>
                            @endif

                        </div>
                    </div>
                </div>

            @empty
                <div class="px-6 py-16 text-center">
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                        <i class="fa-solid fa-ticket text-3xl"></i>
                    </div>

                    <h3 class="mt-5 text-lg font-bold text-slate-900">
                        Vous n'avez pas encore de billet
                    </h3>

                    <p class="mx-auto mt-2 max-w-md text-sm text-slate-500">
                        Vos billets apparaîtront ici après la validation du paiement de vos commandes.
                    </p>

                    <a href="{{ route('evenements.index') }}"
                       class="mt-6 inline-flex items-center gap-2 rounded-xl bg-brand-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-brand-700">
                        <i class="fa-solid fa-calendar-days"></i>
                        Découvrir les événements
                    </a>
                </div>
            @endforelse

            {{-- Pagination --}}
            @if ($billets->hasPages())
                <div class="border-t border-slate-100 px-5 py-4">
                    {{ $billets->links() }}
                </div>
            @endif

        </div>
    </div>
@endsection