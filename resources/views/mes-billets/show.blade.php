 @extends('layouts.app')

@section('title', 'Détails de mon billet - EventPredict')

@section('header')
    <div>
        <p class="mb-1 text-sm font-semibold uppercase tracking-wider text-brand-600">
            ESPACE CLIENT
        </p>
        <h1 class="text-2xl font-extrabold text-slate-900 md:text-3xl">
            Détails de mon billet
        </h1>
        <p class="mt-1 text-sm text-slate-500">
            Consultez les informations et le statut de votre billet.
        </p>
    </div>
@endsection

@section('content')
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

        $commandePayee = $commande?->statut_commande === 'payee';
    @endphp

    <div class="mx-auto max-w-5xl space-y-6">

        {{-- Retour --}}
        <div>
            <a href="{{ route('mes-billets.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 transition hover:text-brand-600">
               
                <i class="fa-solid fa-arrow-left"></i>
                Retour à mes billets
            </a>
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

        {{-- En-tête du billet --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="bg-gradient-to-r from-brand-700 to-brand-500 px-6 py-7 text-white md:px-8">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                    <div>
                        <p class="text-sm font-semibold uppercase tracking-wider text-white/80">
                            Mon billet
                        </p>

                        <h2 class="mt-1 text-2xl font-extrabold">
                            Billet #{{ $billet->id_billet }}
                        </h2>

                        <p class="mt-2 text-sm text-white/80">
                            Référence : {{ $billet->code_unique ?? 'Non disponible' }}
                        </p>
                    </div>

                    <span class="inline-flex w-fit items-center gap-2 rounded-full bg-white px-4 py-2 text-sm font-bold {{ $statut === 'valide' ? 'text-emerald-700' : ($statut === 'utilise' ? 'text-slate-700' : 'text-red-700') }}">
                        <i class="fa-solid fa-circle-check"></i>
                        {{ $statutLabel }}
                    </span>

                </div>
            </div>

            <div class="space-y-7 p-6 md:p-8">

                {{-- Événement --}}
                <section>
                    <div class="mb-4 flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                            <i class="fa-solid fa-calendar-days"></i>
                        </span>

                        <div>
                            <h3 class="font-bold text-slate-2000">Informations sur l'événement</h3>
                            <p class="text-sm text-slate-500">Événement associé à votre billet</p>
                        </div>
                    </div>

                    <div class="rounded-xl border border-slate-2000 bg-slate-50 p-5">
                        <h4 class="text-lg font-extrabold text-slate-900">
                            {{ $evenement?->titre ?? 'Événement indisponible' }}
                        </h4>

                        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">

                            <div>
                                <p class="font-bold text-slate-2000">
                                    Date de début
                                </p>
                                <p class="mt-1 font-semibold text-slate-500">
                                    {{ $evenement?->date_debut
                                        ? \Carbon\Carbon::parse($evenement->date_debut)->format('d/m/Y à H:i')
                                        : 'Non renseignée' }}
                                </p>
                            </div>

                            <div>
                                <p class="font-bold text-slate-2000">
                                    Date de fin
                                </p>
                                <p class="mt-1 font-semibold text-slate-500">
                                    {{ $evenement?->date_fin
                                        ? \Carbon\Carbon::parse($evenement->date_fin)->format('d/m/Y à H:i')
                                        : 'Non renseignée' }}
                                </p>
                            </div>

                            @if ($evenement?->lieu)
                                <div class="sm:col-span-2">
                                    <p class="font-bold text-slate-2000">
                                        Lieu
                                    </p>
                                    <p class="mt-1 font-semibold text-slate-500">
                                        <i class="fa-solid fa-location-dot mr-2 text-brand-600"></i>
                                        {{ $evenement->lieu }}
                                    </p>
                                </div>
                            @endif

                        </div>
                    </div>
                </section>

                {{-- Informations du billet --}}
                <section>
                    <div class="mb-4 flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-purple-50 text-purple-600">
                            <i class="fa-solid fa-ticket"></i>
                        </span>

                        <div>
                            <h3 class="font-bold text-slate-900">Informations du billet</h3>
                            <p class="text-sm text-slate-500">Caractéristiques de votre accès</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                        <div class="rounded-xl border border-slate-200 p-4">
                            <p class="font-bold text-slate-2000">
                                Identifiant
                            </p>
                            <p class="mt-2 font-bold text-slate-500">
                                #{{ $billet->id_billet }}
                            </p>
                        </div>

                        <div class="rounded-xl border border-slate-200 p-4">
                            <p class="font-bold text-slate-2000">
                                Référence unique
                            </p>
                            <p class="mt-2 break-all font-bold text-slate-500">
                                {{ $billet->code_unique ?? 'Non disponible' }}
                            </p>
                        </div>

                        <div class="rounded-xl border border-slate-200 p-4">
                            <p class="font-bold text-slate-2000">
                                Catégorie
                            </p>
                            <p class="mt-2 font-bold text-slate-500">
                                {{ $categorie?->nom_categorie ?? $categorie?->libelle_categorie ?? 'Non renseignée' }}
                            </p>
                        </div>

                        <div class="rounded-xl border border-slate-200 p-4">
                            <p class="font-bold text-slate-2000">
                                Quantité commandée
                            </p>
                            <p class="mt-2 font-bold text-slate-500">
                                {{ $ligne?->quantite ?? 1 }}
                            </p>
                        </div>

                        <div class="rounded-xl border border-slate-200 p-4">
                            <p class="font-bold text-slate-2000">
                                Statut du billet
                            </p>
                            <p class="mt-2 font-bold text-slate-500">
                                {{ $statutLabel }}
                            </p>
                        </div>

                        <div class="rounded-xl border border-slate-200 p-4">
                            <p class="font-bold text-slate-2000">
                                Date d'utilisation
                            </p>
                            <p class="mt-2 font-bold text-slate-500">
                                {{ $billet->date_utilisation
                                    ? \Carbon\Carbon::parse($billet->date_utilisation)->format('d/m/Y à H:i')
                                    : 'Pas encore utilisé' }}
                            </p>
                        </div>

                    </div>
                </section>

                {{-- Commande --}}
                <section>
                    <div class="mb-4 flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                            <i class="fa-solid fa-receipt"></i>
                        </span>

                        <div>
                            <h3 class="font-bold text-slate-900">Commande associée</h3>
                            <p class="text-sm text-slate-500">Informations sur l'achat</p>
                        </div>
                    </div>

                    <div class="rounded-xl border border-slate-200 p-5">
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                            <div>
                                <p class="font-bold text-slate-2000">
                                    Numéro de commande
                                </p>
                                <p class="mt-1 font-bold text-slate-500">
                                    {{ $commande?->id_commande ? '#' . $commande->id_commande : 'Non disponible' }}
                                </p>
                            </div>

                            <div>
                                <p class="font-bold text-slate-2000">
                                    Statut de la commande
                                </p>
                                <p class="mt-1 font-bold {{ $commandePayee ? 'text-emerald-600' : 'text-amber-600' }}">
                                    {{ $commande?->statut_commande ?? 'Non disponible' }}
                                </p>
                            </div>

                            @if ($commande?->date_commande)
                                <div>
                                    <p class="font-bold text-slate-2000">
                                        Date de commande
                                    </p>
                                    <p class="mt-1 font-bold text-slate-500">
                                        {{ \Carbon\Carbon::parse($commande->date_commande)->format('d/m/Y à H:i') }}
                                    </p>
                                </div>
                            @endif

                        </div>
                    </div>
                </section>

                {{-- Actions --}}
                <div class="flex flex-col gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:justify-between">

                    <a href="{{ route('mes-billets.index') }}"
                       class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                        <i class="fa-solid fa-arrow-left"></i>
                        Retour à mes billets
                    </a>

                    @if ($commandePayee)
                        <a href="{{ route('mes-billets.pdf', $billet->id_billet) }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-brand-700">
                           
                            <i class="fa-solid fa-file-pdf"></i>
                            Télécharger mon billet
                        </a>
                    @else
                        <span class="inline-flex items-center justify-center gap-2 rounded-xl bg-amber-50 px-5 py-3 text-sm font-semibold text-amber-700">
                            <i class="fa-solid fa-clock"></i>
                            Billet disponible après paiement
                        </span>
                    @endif

                </div>

            </div>
        </div>

    </div>
@endsection