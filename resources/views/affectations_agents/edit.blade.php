
@extends('layouts.app')

@section('title', 'Modifier une affectation | EventPredict')

@section('header')
    <div class="flex items-center gap-3">
        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
            <i class="fa-solid fa-pen-to-square text-lg"></i>
        </div>
        <div>
            <h1 class="text-xl font-bold text-slate-900">
                Modifier l’affectation
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Mettre à jour l’agent ou l’événement associé
            </p>
        </div>
    </div>
@endsection

@section('content')
<div class="mx-auto max-w-3xl">

    <div class="mb-6 flex items-start gap-3 rounded-2xl border border-amber-200 bg-amber-50 p-4">
        <i class="fa-solid fa-pen-to-square mt-0.5 text-amber-600"></i>
        <div>
            <p class="text-sm font-semibold text-amber-900">
                Modification en cours
            </p>
            <p class="mt-1 text-sm leading-6 text-amber-800">
                Vérifie les nouvelles informations avant d’enregistrer.
                Une affectation identique ne peut pas être créée en double.
            </p>
        </div>
    </div>

    @if ($errors->any())
        <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 p-4 text-rose-800">
            <div class="flex items-center gap-2 font-semibold">
                <i class="fa-solid fa-triangle-exclamation"></i>
                Certaines informations doivent être corrigées
            </div>
            <ul class="mt-2 list-inside list-disc space-y-1 text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-6 py-5 sm:px-8">
            <h2 class="font-bold text-slate-900">
                Affectation actuelle
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Agent ID {{ $affectation->id_utilisateur }}
                · Événement ID {{ $affectation->id_evenement }}
            </p>
        </div>

        <form
            action="{{ route('affectations-agents.update', [
                'evenement' => $affectation->id_evenement,
                'agent' => $affectation->id_utilisateur
            ]) }}"
            method="POST"
            class="p-6 sm:p-8"
        >
            @method('PUT')
            @include('affectations_agents._form')
        </form>
    </div>

</div>
@endsection
