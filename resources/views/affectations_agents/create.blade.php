
@extends('layouts.app')

@section('title', 'Nouvelle affectation | EventPredict')

@section('header')
    <div class="flex items-center gap-3">
        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-purple-100 text-purple-700">
            <i class="fa-solid fa-user-plus text-lg"></i>
        </div>
        <div>
            <h1 class="text-xl font-bold text-slate-900">
                Nouvelle affectation
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Associer un agent de contrôle à un événement
            </p>
        </div>
    </div>
@endsection

@section('content')
<div class="mx-auto max-w-3xl">

    <div class="mb-6 flex items-start gap-3 rounded-2xl border border-purple-100 bg-purple-50 p-4">
        <i class="fa-solid fa-circle-info mt-0.5 text-purple-600"></i>
        <div>
            <p class="text-sm font-semibold text-purple-900">
                À propos de l’affectation
            </p>
            <p class="mt-1 text-sm leading-6 text-purple-800">
                Sélectionne un agent de contrôle et l’événement auquel il sera affecté.
                Un même agent ne peut pas être affecté deux fois au même événement.
            </p>
        </div>
    </div>

    @if ($errors->any())
        <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 p-4 text-rose-800">
            <div class="flex items-center gap-2 font-semibold">
                <i class="fa-solid fa-triangle-exclamation"></i>
                Vérifie les informations saisies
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
                Informations de l’affectation
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Les champs marqués d’un astérisque sont obligatoires.
            </p>
        </div>

        <form action="{{ route('affectations-agents.store') }}" method="POST"
              class="p-6 sm:p-8">
            @include('affectations_agents._form')
        </form>
    </div>

</div>
@endsection
