
@extends('layouts.app')

@section('title', 'Paiement de la commande — EventPredict')

@section('content')
<div class="mx-auto max-w-4xl space-y-7">

    <a href="{{ route('mes-commandes.index') }}"
       class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 transition hover:text-purple-700">
        <i class="fa-solid fa-arrow-left"></i>
        Retour à mes commandes
    </a>

    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-purple-950 via-purple-900 to-fuchsia-900 p-6 text-white shadow-xl sm:p-8">
        <div class="pointer-events-none absolute -right-12 -top-16 h-56 w-56 rounded-full bg-purple-400/10"></div>

        <div class="relative flex items-start gap-4">
            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl border border-white/15 bg-white/10">
                <i class="fa-solid fa-credit-card text-2xl"></i>
            </div>

            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-purple-200">
                    Espace client
                </p>
                <h1 class="mt-2 text-2xl font-extrabold sm:text-3xl">
                    Finaliser le paiement
                </h1>
                <p class="mt-2 max-w-xl text-sm leading-6 text-purple-100">
                    Vérifie le détail de ta commande avant de confirmer le paiement
                    et de générer tes billets.
                </p>
            </div>
        </div>

        <div class="relative mt-6 flex flex-wrap gap-3 text-xs font-semibold">
            <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-2">
                <i class="fa-solid fa-shield-halved"></i>
                Processus sécurisé côté serveur
            </span>
            <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-2">
                <i class="fa-solid fa-ticket"></i>
                Génération des billets après confirmation
            </span>
        </div>
    </div>

    @if(session('error'))
        <div class="flex items-start gap-3 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-rose-800">
            <i class="fa-solid fa-circle-exclamation mt-0.5 text-lg"></i>
            <p class="text-sm font-medium">{{ session('error') }}</p>
        </div>
    @endif

    @if($paiement && $paiement->statut_paiement !== 'reussi')
        <div class="flex items-start gap-3 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-amber-900">
            <i class="fa-solid fa-clock mt-0.5 text-lg"></i>
            <div>
                <p class="font-bold">Nouvelle tentative de paiement</p>
                <p class="mt-1 text-sm">
                    Un paiement précédent existe avec le statut
                    « {{ $paiement->statut_paiement }} ».
                    Tu peux relancer la simulation.
                </p>
            </div>
        </div>
    @endif

    <form method="POST"
          action="{{ route('paiements.store', $commande->id_commande) }}">
        @csrf

        @include('paiements._form')
    </form>

    <p class="text-center text-xs leading-5 text-slate-400">
        EventPredict · Vérifie les informations de ta commande avant confirmation.
    </p>
</div>
@endsection
