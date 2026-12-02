
@extends('layouts.app')

@section('title', 'Modifier un utilisateur — EventPredict')

@section('content')
<div class="mx-auto max-w-4xl">

    <div class="mb-7 flex items-center gap-3 text-sm text-slate-500">
        <a href="{{ route('dashboard') }}" class="transition hover:text-purple-700">
            Tableau de bord
        </a>
        <i class="fa-solid fa-chevron-right text-xs"></i>
        <a href="{{ route('utilisateurs.index') }}" class="transition hover:text-purple-700">
            Utilisateurs
        </a>
        <i class="fa-solid fa-chevron-right text-xs"></i>
        <span class="font-semibold text-slate-800">Modification</span>
    </div>

    <div class="mb-7">
        <div class="mb-2 inline-flex items-center gap-2 rounded-full bg-amber-50 px-3 py-1.5 text-xs font-bold uppercase tracking-wider text-amber-700">
            <i class="fa-solid fa-user-pen"></i>
            Modification
        </div>
        <h1 class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
            Modifier un utilisateur
        </h1>
        <p class="mt-2 text-sm leading-6 text-slate-500">
            Mettez à jour les informations de
            <span class="font-semibold text-slate-700">
                {{ $utilisateur->prenom }} {{ $utilisateur->nom }}
            </span>.
        </p>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex items-center gap-3 border-b border-slate-100 bg-slate-50/80 px-6 py-5">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-white text-amber-600 shadow-sm">
                <i class="fa-solid fa-pen-to-square"></i>
            </div>
            <div>
                <h2 class="font-bold text-slate-800">Informations du compte</h2>
                <p class="text-xs text-slate-500">Les champs marqués * sont obligatoires.</p>
            </div>
        </div>

        <form
            method="POST"
            action="{{ route('utilisateurs.update', $utilisateur->id) }}"
            class="p-6 sm:p-8"
        >
            @csrf
            @method('PUT')
            @include('utilisateurs._form')
        </form>
    </div>

</div>
@endsection
