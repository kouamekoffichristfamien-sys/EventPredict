@extends('layouts.app')

@section('title', 'Nouvelle prédiction — EventPredict')

@section('content')
<div class="mx-auto max-w-4xl">

    <div class="mb-6">
        <a href="{{ route('predictions.index') }}"
           class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 transition hover:text-purple-700">
            <i class="fa-solid fa-arrow-left"></i>
            Retour aux prédictions
        </a>
    </div>

    <div class="mb-7 flex items-center gap-4">
        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-purple-600 to-fuchsia-700 text-white shadow-lg shadow-purple-900/20">
            <i class="fa-solid fa-wand-magic-sparkles text-xl"></i>
        </div>

        <div>
            <p class="mb-1 text-xs font-bold uppercase tracking-widest text-purple-700">
                EventPredict · Intelligence artificielle
            </p>
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
                Nouvelle prédiction
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Enregistre une estimation de fréquentation pour un événement.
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

    <div class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-xl shadow-slate-200/50">
        <div class="h-1.5 bg-gradient-to-r from-purple-600 via-fuchsia-600 to-orange-400"></div>

        <div class="border-b border-slate-100 px-5 py-5 sm:px-8">
            <h2 class="font-bold text-slate-900">Informations de la prédiction</h2>
            <p class="mt-1 text-sm text-slate-500">
                Les champs marqués d'un astérisque (*) sont obligatoires.
            </p>
        </div>

        <div class="p-5 sm:p-8">
            <form method="POST" action="{{ route('predictions.store') }}">
                @csrf
                @include('predictions._form')
            </form>
        </div>
    </div>

    <p class="mt-5 text-center text-xs text-slate-400">
        <i class="fa-solid fa-shield-halved mr-1"></i>
        Les données soumises sont validées avant leur enregistrement.
    </p>
</div>
@endsection
