@extends('layouts.app')

@section('title', 'Modifier une prédiction — EventPredict')

@section('content')
<div class="mx-auto max-w-4xl">

    <div class="mb-6">
        <a href="{{ route('predictions.show', $prediction->id_prediction) }}"
           class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 transition hover:text-purple-700">
            <i class="fa-solid fa-arrow-left"></i>
            Retour au détail
        </a>
    </div>

    <div class="mb-7 flex items-center gap-4">
        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-fuchsia-600 to-purple-700 text-white shadow-lg shadow-purple-900/20">
            <i class="fa-solid fa-pen-to-square text-xl"></i>
        </div>

        <div>
            <p class="mb-1 text-xs font-bold uppercase tracking-widest text-fuchsia-700">
                Gestion des prédictions
            </p>
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
                Modifier la prédiction
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Référence #{{ $prediction->id_prediction }}
            </p>
        </div>
    </div>

    @if($errors->any())
        <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 p-5 text-rose-800">
            <div class="flex items-center gap-2 font-bold">
                <i class="fa-solid fa-circle-exclamation"></i>
                Certaines informations doivent être corrigées.
            </div>
            <ul class="mt-3 list-inside list-disc space-y-1 text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="mb-6 flex gap-3 rounded-2xl border border-purple-100 bg-purple-50 p-4 text-sm text-purple-900">
        <i class="fa-solid fa-circle-info mt-0.5 text-purple-600"></i>
        <p>
            L'événement et le modèle d'origine sont conservés.
            Tu peux modifier l'estimation et les paramètres associés.
        </p>
    </div>

    <div class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-xl shadow-slate-200/50">
        <div class="h-1.5 bg-gradient-to-r from-fuchsia-600 via-purple-600 to-orange-400"></div>

        <div class="border-b border-slate-100 px-5 py-5 sm:px-8">
            <h2 class="font-bold text-slate-900">Paramètres à mettre à jour</h2>
            <p class="mt-1 text-sm text-slate-500">
                Vérifie les valeurs avant d'enregistrer les changements.
            </p>
        </div>

        <div class="p-5 sm:p-8">
            <form method="POST"
                  action="{{ route('predictions.update', $prediction->id_prediction) }}">
                @csrf
                @method('PUT')

                @include('predictions._form')
            </form>
        </div>
    </div>
</div>
@endsection
