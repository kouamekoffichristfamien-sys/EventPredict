
@extends('layouts.app')

@section('title', 'Modifier le billet #' . $billet->id_billet . ' - EventPredict')

@section('header')
    <div>
        <div class="flex items-center gap-2 text-sm text-slate-500">
            <a href="{{ route('billets.index') }}" class="hover:text-purple-600">
                Billets
            </a>
            <i class="fa-solid fa-chevron-right text-xs"></i>
            <a href="{{ route('billets.show', $billet->id_billet) }}" class="hover:text-purple-600">
                Billet #{{ $billet->id_billet }}
            </a>
            <i class="fa-solid fa-chevron-right text-xs"></i>
            <span class="text-slate-700">Modification</span>
        </div>

        <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900">
            Modifier le statut du billet
        </h1>

        <p class="mt-1 text-sm text-slate-500">
            Référence : {{ $billet->code_unique }}
        </p>
    </div>

    <div class="hidden h-12 w-12 items-center justify-center rounded-2xl bg-amber-50 text-amber-600 sm:flex">
        <i class="fa-solid fa-pen-to-square text-xl"></i>
    </div>
@endsection

@section('content')

    @php
        $statut = $billet->statut_billet ?? 'inconnu';

        $couleurs = [
            'valide' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
            'utilise' => 'bg-purple-50 text-purple-700 ring-purple-600/20',
            'annule' => 'bg-rose-50 text-rose-700 ring-rose-600/20',
            'expire' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
        ];

        $couleur = $couleurs[$statut] ?? 'bg-slate-100 text-slate-700 ring-slate-500/20';
    @endphp

    <div class="mx-auto max-w-3xl space-y-6">

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-purple-50 text-purple-600">
                        <i class="fa-solid fa-ticket text-xl"></i>
                    </div>

                    <div>
                        <p class="text-sm text-slate-500">Billet sélectionné</p>
                        <h2 class="mt-1 font-bold text-slate-900">
                            {{ $billet->code_unique }}
                        </h2>
                    </div>
                </div>

                <span class="inline-flex w-fit items-center gap-2 rounded-full px-3 py-1.5 text-sm font-semibold ring-1 ring-inset {{ $couleur }}">
                    <span class="h-2 w-2 rounded-full bg-current"></span>
                    {{ ucfirst($statut) }}
                </span>

            </div>

            <div class="mt-5 grid grid-cols-1 gap-4 border-t border-slate-100 pt-5 sm:grid-cols-2">

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                        Identifiant interne
                    </p>
                    <p class="mt-2 font-bold text-slate-900">
                        #{{ $billet->id_billet }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                        Date d'utilisation
                    </p>
                    <p class="mt-2 font-bold text-slate-900">
                        {{ $billet->date_utilisation
                            ? $billet->date_utilisation->format('d/m/Y à H:i')
                            : 'Non utilisé' }}
                    </p>
                </div>

            </div>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-100 px-6 py-5 sm:px-8">
                <h2 class="font-bold text-slate-900">
                    Modification du statut
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Choisis le statut correspondant à la situation réelle du billet.
                </p>
            </div>

            <form
                action="{{ route('billets.update', $billet->id_billet) }}"
                method="POST"
                class="p-6 sm:p-8"
            >
                @include('billets._form')
            </form>

        </div>
    </div>
@endsection
