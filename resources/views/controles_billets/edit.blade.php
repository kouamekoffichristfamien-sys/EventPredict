{{-- resources/views/controles_billets/edit.blade.php --}}

@extends('layouts.app')

@section('title', 'Modification indisponible - EventPredict')

@section('header')
    <div>
        <p class="mb-1 text-sm font-bold uppercase tracking-wider text-amber-600">
            Historique de sécurité
        </p>
        <h1 class="text-2xl font-extrabold text-slate-900 md:text-3xl">
            Modification indisponible
        </h1>
        <p class="mt-1 text-sm text-slate-500">
            Les contrôles enregistrés sont conservés comme traces de sécurité.
        </p>
    </div>
@endsection

@section('content')

<div class="mx-auto max-w-3xl">

    <div class="overflow-hidden rounded-3xl border border-amber-200 bg-white shadow-sm">

        <div class="flex justify-center bg-amber-50 px-6 py-8">
            <div class="flex h-20 w-20 items-center justify-center rounded-3xl bg-amber-100 text-amber-600">
                <i class="fa-solid fa-lock text-3xl"></i>
            </div>
        </div>

        <div class="p-6 text-center md:p-10">
            <h2 class="text-xl font-extrabold text-slate-900">
                Ce contrôle est en lecture seule
            </h2>

            <p class="mx-auto mt-3 max-w-xl text-sm leading-7 text-slate-600">
                Pour garantir la fiabilité de l'historique, les résultats des contrôles
                ne peuvent pas être modifiés depuis cette interface.
                Chaque tentative doit conserver son résultat d'origine.
            </p>

            <div class="mx-auto mt-6 max-w-md rounded-xl border border-slate-200 bg-slate-50 p-4 text-left">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500">
                    Contrôle concerné
                </p>
                <p class="mt-2 font-bold text-slate-900">
                    Référence #{{ $controle->id_controle }}
                </p>
                <p class="mt-1 text-sm text-slate-500">
                    Résultat :
                    {{ $controle->resultat_controle === 'accepte' ? 'Accepté' : 'Refusé' }}
                </p>
            </div>

            <a href="{{ route('controles-billets.index') }}"
               class="mt-8 inline-flex items-center justify-center gap-2 rounded-xl bg-brand-600 px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-brand-700">
                <i class="fa-solid fa-arrow-left"></i>
                Retour à l'historique
            </a>
        </div>
    </div>

</div>

@endsection

