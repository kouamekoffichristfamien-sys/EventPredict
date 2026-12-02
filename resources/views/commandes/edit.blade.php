{{-- resources/views/commandes/edit.blade.php --}}

@extends('layouts.app')

@section('title', 'Modifier la commande - EventPredict')

@section('header')
    <div>
        <p class="mb-1 text-sm font-bold uppercase tracking-wider text-brand-600">
            Administration
        </p>
        <h1 class="text-2xl font-extrabold text-slate-900 md:text-3xl">
            Modifier la commande #{{ $commande->id_commande }}
        </h1>
        <p class="mt-1 text-sm text-slate-500">
            Modifiez le statut autorisé ou la date d'expiration.
        </p>
    </div>
@endsection

@section('content')

<div class="mx-auto max-w-3xl space-y-6">

    <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5">
        <div class="flex items-start gap-3">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                <i class="fa-solid fa-shield-halved"></i>
            </div>

            <div>
                <h2 class="font-bold text-amber-900">Modification encadrée</h2>
                <p class="mt-1 text-sm leading-6 text-amber-800">
                    Le statut « Payée » doit être confirmé par le processus de paiement.
                    Une commande ayant un paiement réussi ne peut pas être annulée par ce formulaire.
                </p>
            </div>
        </div>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-100 px-6 py-5 md:px-8">
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-purple-50 text-brand-600">
                    <i class="fa-solid fa-pen-to-square text-lg"></i>
                </div>

                <div>
                    <h2 class="font-extrabold text-slate-900">
                        Informations modifiables
                    </h2>
                    <p class="text-sm text-slate-500">
                        Référence de commande : #{{ $commande->id_commande }}
                    </p>
                </div>
            </div>
        </div>

        <div class="p-6 md:p-8">
            <form action="{{ route('commandes.update', $commande->id_commande) }}"
                  method="POST">
                @include('commandes._form')
            </form>
        </div>

    </div>

</div>

@endsection

