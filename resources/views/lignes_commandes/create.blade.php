
@extends('layouts.app')

@section('title', 'Ajouter des billets - EventPredict')

@section('header')
    <div>
        <p class="mb-1 text-sm font-semibold text-brand-600">ESPACE CLIENT</p>
        <h1 class="text-2xl font-extrabold text-slate-900 md:text-3xl">
            Sélectionner des billets
        </h1>
        <p class="mt-1 text-sm text-slate-500">
            Choisissez des billets parmi les différents événements publiés.
        </p>
    </div>
@endsection

@section('content')
<div class="mx-auto max-w-5xl space-y-6">

    {{-- Informations de la commande --}}
    <div class="rounded-3xl bg-gradient-to-r from-brand-900 via-brand-800 to-fuchsia-900 p-6 text-white shadow-lg md:p-8">
        <div class="flex items-start gap-4">
            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-white/10">
                <i class="fa-solid fa-ticket text-2xl"></i>
            </div>

            <div>
                <p class="text-sm font-medium text-purple-200">VOTRE COMMANDE</p>
                <h2 class="mt-1 text-2xl font-extrabold">
                    #{{ $commande->id_commande }}
                </h2>
                <p class="mt-2 text-sm leading-relaxed text-purple-100">
                    Vous pouvez ajouter des billets provenant de plusieurs événements
                    dans cette même commande.
                </p>
            </div>
        </div>

        <div class="mt-6 rounded-2xl border border-white/10 bg-white/10 p-5">
            <p class="text-sm text-purple-100">Montant actuel de la commande</p>
            <p class="mt-1 text-3xl font-extrabold">
                {{ number_format((float) $commande->montant_total, 0, ',', ' ') }}
                <span class="text-base font-semibold text-purple-200">FCFA</span>
            </p>
        </div>
    </div>

    {{-- Sélection des billets --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-6 py-5">
            <h2 class="text-lg font-bold text-slate-900">
                <i class="fa-solid fa-cart-plus mr-2 text-brand-600"></i>
                Événements et catégories disponibles
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Sélectionnez les catégories et les quantités souhaitées.
                Vous pourrez ajouter plusieurs événements à votre commande.
            </p>
        </div>

        <form
            method="POST"
            action="{{ route('commandes.lignes.store', $commande->id_commande) }}"
            class="p-6"
        >
            @csrf

            @include('lignes_commandes._form')

        </form>
    </div>

    {{-- Information sur la réservation --}}
    <div class="flex items-start gap-3 rounded-xl border border-amber-200 bg-amber-50 p-4 text-amber-900">
        <i class="fa-solid fa-clock mt-1"></i>
        <p class="text-sm leading-relaxed">
            Après l'ajout de votre premier billet, vos places sont réservées
            pendant 15 minutes. Vous devez effectuer le paiement avant
            l'expiration de ce délai.
        </p>
    </div>

</div>
@endsection
