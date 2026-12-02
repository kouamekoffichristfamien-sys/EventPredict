
@extends('layouts.app')

@section('title', 'Gestion du paiement — EventPredict')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">

    <a href="{{ route('paiements.index') }}"
       class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-purple-700">
        <i class="fa-solid fa-arrow-left"></i>
        Retour aux paiements
    </a>

    <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
        <div class="bg-gradient-to-r from-purple-950 to-fuchsia-900 p-7 text-white">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-white/10">
                    <i class="fa-solid fa-file-invoice-dollar text-xl"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-extrabold">Gestion du paiement</h1>
                    <p class="mt-1 text-sm text-purple-100">
                        Paiement #{{ $paiement->id_paiement }}
                    </p>
                </div>
            </div>
        </div>

        <div class="space-y-5 p-6 sm:p-8">
            <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5">
                <div class="flex items-start gap-3 text-amber-900">
                    <i class="fa-solid fa-lock mt-1 text-lg"></i>
                    <div>
                        <h2 class="font-bold">Modification non disponible</h2>
                        <p class="mt-2 text-sm leading-6">
                            Les informations d'un paiement enregistré ne doivent pas
                            être modifiées arbitrairement. Pour conserver la traçabilité,
                            utilise un processus explicite de nouvelle tentative ou de
                            remboursement selon le statut du paiement.
                        </p>
                    </div>
                </div>
            </div>

            <div class="divide-y divide-slate-100 rounded-2xl border border-slate-200 px-5">
                <div class="flex flex-wrap justify-between gap-2 py-4">
                    <span class="text-sm text-slate-500">Commande</span>
                    <span class="font-bold text-slate-800">
                        #{{ $paiement->id_commande ?? $paiement->commande?->id_commande ?? '—' }}
                    </span>
                </div>

                <div class="flex flex-wrap justify-between gap-2 py-4">
                    <span class="text-sm text-slate-500">Montant</span>
                    <span class="font-bold text-slate-800">
                        {{ number_format((float) $paiement->montant, 0, ',', ' ') }} FCFA
                    </span>
                </div>

                <div class="flex flex-wrap justify-between gap-2 py-4">
                    <span class="text-sm text-slate-500">Statut</span>
                    <span class="font-bold text-slate-800">
                        {{ ucfirst(str_replace('_', ' ', $paiement->statut_paiement)) }}
                    </span>
                </div>
            </div>

            <a href="{{ route('paiements.show', $paiement->id_paiement) }}"
               class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-purple-700 px-5 py-3 text-sm font-bold text-white transition hover:bg-purple-800">
                <i class="fa-solid fa-eye"></i>
                Consulter le paiement
            </a>
        </div>
    </div>
</div>
@endsection
