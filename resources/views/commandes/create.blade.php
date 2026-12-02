{{-- resources/views/commandes/create.blade.php --}}

@extends('layouts.app')

@section('title', 'Nouvelle commande - EventPredict')

@section('header')
    <div>
        <p class="mb-1 text-sm font-bold uppercase tracking-wider text-brand-600">
            Administration
        </p>
        <h1 class="text-2xl font-extrabold text-slate-900 md:text-3xl">
            Nouvelle commande
        </h1>
        <p class="mt-1 text-sm text-slate-500">
            Créez une commande et associez-la à un client.
        </p>
    </div>
@endsection

@section('content')

<div class="mx-auto max-w-3xl space-y-6">

    <div class="overflow-hidden rounded-3xl bg-gradient-to-r from-brand-900 via-brand-800 to-fuchsia-900 p-6 text-white shadow-lg md:p-8">
        <div class="flex items-center gap-4">
            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-white/10">
                <i class="fa-solid fa-cart-plus text-2xl"></i>
            </div>

            <div>
                <h2 class="text-xl font-extrabold md:text-2xl">
                    Créer une commande
                </h2>
                <p class="mt-2 text-sm leading-6 text-purple-100">
                    Sélectionnez le client concerné et, si nécessaire, définissez
                    une date d'expiration.
                </p>
            </div>
        </div>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-100 px-6 py-5 md:px-8">
            <h2 class="font-extrabold text-slate-900">
                Informations de la commande
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Le montant initial sera de 0 FCFA. Il sera recalculé lorsque des billets seront ajoutés.
            </p>
        </div>

        <div class="p-6 md:p-8">
            <form action="{{ route('commandes.store') }}" method="POST">
                @include('commandes._form')
            </form>
        </div>

    </div>

    <div class="rounded-2xl border border-purple-100 bg-purple-50 p-5">
        <div class="flex items-start gap-3">
            <i class="fa-solid fa-circle-info mt-1 text-lg text-brand-600"></i>
            <div>
                <h3 class="font-bold text-slate-900">Étape suivante</h3>
                <p class="mt-1 text-sm leading-6 text-slate-600">
                    Après la création, vous pourrez ouvrir la commande pour consulter
                    ses détails. L'ajout de billets et le paiement suivent leurs propres processus.
                </p>
            </div>
        </div>
    </div>

</div>

@endsection

