
@extends('layouts.app')

@section('title', 'Détail du paiement — EventPredict')

@section('content')
@php
    $statut = strtolower($paiement->statut_paiement ?? '');

    $statutReussi = $statut === 'reussi';
    $statutEchoue = in_array($statut, ['echoue', 'échec', 'echec'], true);

    $couleur = $statutReussi
        ? 'emerald'
        : ($statutEchoue ? 'rose' : 'amber');

    $libelleStatut = $statutReussi
        ? 'Paiement réussi'
        : ($statutEchoue
            ? 'Paiement échoué'
            : ucfirst(str_replace('_', ' ', $statut ?: 'inconnu')));
@endphp

<div class="mx-auto max-w-5xl space-y-7">

    <a href="{{ route('paiements.index') }}"
       class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 transition hover:text-purple-700">
        <i class="fa-solid fa-arrow-left"></i>
        Retour aux paiements
    </a>

    {{-- En-tête --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <p class="mb-2 text-xs font-bold uppercase tracking-widest text-purple-700">
                EventPredict · Transactions
            </p>
            <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">
                Détail du paiement
            </h1>
            <p class="mt-2 text-sm text-slate-500">
                Référence interne #{{ $paiement->id_paiement }}
            </p>
        </div>

        <span class="inline-flex w-fit items-center gap-2 rounded-full px-4 py-2 text-sm font-bold
            {{ $statutReussi ? 'bg-emerald-50 text-emerald-700' : ($statutEchoue ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-700') }}">
            <i class="fa-solid {{ $statutReussi ? 'fa-circle-check' : ($statutEchoue ? 'fa-circle-xmark' : 'fa-clock') }}"></i>
            {{ $libelleStatut }}
        </span>
    </div>

    @if(session('success'))
        <div class="flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-800">
            <i class="fa-solid fa-circle-check text-lg"></i>
            <p class="text-sm font-medium">{{ session('success') }}</p>
        </div>
    @endif

    @if(session('error'))
        <div class="flex items-center gap-3 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-rose-800">
            <i class="fa-solid fa-circle-exclamation text-lg"></i>
            <p class="text-sm font-medium">{{ session('error') }}</p>
        </div>
    @endif

    {{-- Montant principal --}}
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-purple-950 via-purple-900 to-fuchsia-900 p-6 text-white shadow-xl sm:p-9">
        <div class="pointer-events-none absolute -right-16 -top-16 h-64 w-64 rounded-full bg-purple-400/10"></div>

        <div class="relative grid grid-cols-1 items-center gap-6 md:grid-cols-2">
            <div>
                <div class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1.5 text-xs font-semibold text-purple-100">
                    <i class="fa-solid fa-wallet"></i>
                    Montant de la transaction
                </div>

                <p class="mt-5 break-words text-4xl font-extrabold tracking-tight sm:text-5xl">
                    {{ number_format((float) $paiement->montant, 0, ',', ' ') }}
                    <span class="text-xl text-purple-200">FCFA</span>
                </p>

                <p class="mt-3 text-sm text-purple-100">
                    {{ $paiement->mode_paiement
                        ? 'Mode : ' . ucfirst(str_replace('_', ' ', $paiement->mode_paiement))
                        : 'Mode de paiement non renseigné' }}
                </p>
            </div>

            <div class="rounded-2xl border border-white/15 bg-white/10 p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-purple-200">
                    Référence de paiement
                </p>

                <p class="mt-3 break-all font-mono text-sm font-bold leading-6 text-white">
                    {{ $paiement->reference_paiement ?: 'Non disponible' }}
                </p>

                <button type="button"
                        onclick="navigator.clipboard.writeText(@js($paiement->reference_paiement ?? ''))"
                        class="mt-4 inline-flex items-center gap-2 rounded-lg border border-white/20 bg-white/10 px-3 py-2 text-xs font-bold text-white transition hover:bg-white/20">
                    <i class="fa-regular fa-copy"></i>
                    Copier la référence
                </button>
            </div>
        </div>
    </div>

    {{-- Informations --}}
    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center gap-3 border-b border-slate-100 px-5 py-4">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-purple-50 text-purple-700">
                    <i class="fa-solid fa-file-invoice"></i>
                </div>
                <div>
                    <h2 class="font-bold text-slate-900">Informations du paiement</h2>
                    <p class="text-xs text-slate-500">Données de la transaction</p>
                </div>
            </div>

            <div class="divide-y divide-slate-100 px-5">
                <div class="flex items-start justify-between gap-4 py-4">
                    <span class="text-sm text-slate-500">Identifiant</span>
                    <span class="text-sm font-bold text-slate-800">
                        #{{ $paiement->id_paiement }}
                    </span>
                </div>

                <div class="flex items-start justify-between gap-4 py-4">
                    <span class="text-sm text-slate-500">Date du paiement</span>
                    <span class="text-right text-sm font-bold text-slate-800">
                        @if($paiement->date_paiement)
                            {{ $paiement->date_paiement->format('d/m/Y à H:i') }}
                        @else
                            Non disponible
                        @endif
                    </span>
                </div>

                <div class="flex items-start justify-between gap-4 py-4">
                    <span class="text-sm text-slate-500">Mode</span>
                    <span class="text-right text-sm font-bold text-slate-800">
                        {{ ucfirst(str_replace('_', ' ', $paiement->mode_paiement ?? '—')) }}
                    </span>
                </div>

                <div class="flex items-start justify-between gap-4 py-4">
                    <span class="text-sm text-slate-500">Statut</span>
                    <span class="text-right text-sm font-bold
                        {{ $statutReussi ? 'text-emerald-700' : ($statutEchoue ? 'text-rose-700' : 'text-amber-700') }}">
                        {{ $libelleStatut }}
                    </span>
                </div>
            </div>
        </section>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center gap-3 border-b border-slate-100 px-5 py-4">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-fuchsia-50 text-fuchsia-700">
                    <i class="fa-solid fa-bag-shopping"></i>
                </div>
                <div>
                    <h2 class="font-bold text-slate-900">Commande associée</h2>
                    <p class="text-xs text-slate-500">Informations de la commande</p>
                </div>
            </div>

            <div class="divide-y divide-slate-100 px-5">
                <div class="flex items-start justify-between gap-4 py-4">
                    <span class="text-sm text-slate-500">Numéro</span>
                    <span class="text-sm font-bold text-slate-800">
                        @if($paiement->commande)
                            CMD-{{ $paiement->commande->id_commande }}
                        @else
                            Indisponible
                        @endif
                    </span>
                </div>

                <div class="flex items-start justify-between gap-4 py-4">
                    <span class="text-sm text-slate-500">Statut de la commande</span>
                    <span class="text-right text-sm font-bold text-slate-800">
                        {{ $paiement->commande
                            ? ucfirst(str_replace('_', ' ', $paiement->commande->statut_commande))
                            : 'Indisponible' }}
                    </span>
                </div>

                <div class="flex items-start justify-between gap-4 py-4">
                    <span class="text-sm text-slate-500">Montant de la commande</span>
                    <span class="text-right text-sm font-bold text-slate-800">
                        @if($paiement->commande)
                            {{ number_format((float) $paiement->commande->montant_total, 0, ',', ' ') }} FCFA
                        @else
                            —
                        @endif
                    </span>
                </div>

                <div class="flex items-start justify-between gap-4 py-4">
                    <span class="text-sm text-slate-500">Cohérence du montant</span>
                    <span class="text-right text-xs font-semibold
                        {{ $paiement->commande && (float) $paiement->montant === (float) $paiement->commande->montant_total ? 'text-emerald-700' : 'text-slate-500' }}">
                        @if($paiement->commande && (float) $paiement->montant === (float) $paiement->commande->montant_total)
                            Montants identiques
                        @else
                            À vérifier
                        @endif
                    </span>
                </div>
            </div>
        </section>
    </div>

    {{-- Note --}}
    <div class="flex items-start gap-3 rounded-2xl border border-purple-100 bg-purple-50 p-5">
        <i class="fa-solid fa-circle-info mt-0.5 text-purple-700"></i>
        <div>
            <h3 class="text-sm font-bold text-purple-950">Traçabilité de la transaction</h3>
            <p class="mt-1 text-sm leading-6 text-purple-900/80">
                Cette interface présente les données enregistrées dans EventPredict.
                Le mode « simulation » ne constitue pas une confirmation bancaire réelle.
            </p>
        </div>
    </div>

    <div class="flex justify-end pb-2">
        <a href="{{ route('paiements.index') }}"
           class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
            <i class="fa-solid fa-arrow-left"></i>
            Retour à la liste
        </a>
    </div>
</div>
@endsection
