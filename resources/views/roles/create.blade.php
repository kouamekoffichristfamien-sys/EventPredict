
@extends('layouts.app')

@section('title', 'Créer un rôle — EventPredict')

@section('content')

<div class="mx-auto max-w-3xl">

    {{-- Retour --}}
    <div class="mb-6">
        <a href="{{ route('roles.index') }}"
           class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 transition hover:text-purple-700">
            <i class="fa-solid fa-arrow-left"></i>
            Retour à la gestion des rôles
        </a>
    </div>

    {{-- En-tête --}}
    <div class="mb-6">
        <span class="mb-3 inline-flex items-center gap-2 rounded-full bg-purple-100 px-3 py-1 text-xs font-bold tracking-wide text-purple-700">
            <i class="fa-solid fa-shield-halved"></i>
            ADMINISTRATION
        </span>

        <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
            Créer un rôle
        </h1>

        <p class="mt-2 text-sm leading-relaxed text-slate-500">
            Définissez un nouveau rôle pour organiser les accès et les responsabilités des utilisateurs.
        </p>
    </div>

    {{-- Formulaire --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="flex items-center gap-4 border-b border-slate-100 bg-slate-50/70 px-6 py-5 sm:px-8">

            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-purple-100 text-xl text-purple-700">
                <i class="fa-solid fa-plus"></i>
            </div>

            <div>
                <h2 class="font-bold text-slate-900">Informations du rôle</h2>
                <p class="mt-1 text-xs text-slate-500">
                    Les champs marqués d'un * sont obligatoires.
                </p>
            </div>
        </div>

        <div class="p-6 sm:p-8">

            {{-- Erreurs de validation --}}
            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 p-4" role="alert">
                    <div class="mb-2 flex items-center gap-2 font-semibold text-rose-800">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        Impossible de créer le rôle.
                    </div>

                    <ul class="list-inside list-disc space-y-1 text-sm text-rose-700">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('roles.store') }}">
                @csrf
                @include('roles._form')
            </form>

        </div>
    </div>

    <p class="mt-5 text-center text-xs text-slate-400">
        EventPredict · Gestion des accès
    </p>

</div>

@endsection
