
@extends('layouts.app')

@section('title', 'Attribuer un rôle — EventPredict')

@section('content')

<div class="py-4 sm:py-6">

    {{-- En-tête --}}
    <div class="mb-8">
        <a href="{{ route('utilisateur-roles.index') }}"
           class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 transition hover:text-brand-600">
            <i class="fa-solid fa-arrow-left"></i>
            Retour aux attributions
        </a>

        <div class="mt-5 flex items-start gap-4">
            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-brand-100 text-2xl text-brand-700">
                <i class="fa-solid fa-user-shield"></i>
            </div>

            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-brand-600">
                    Administration
                </span>
                <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
                    Attribuer un rôle
                </h1>
                <p class="mt-2 text-sm text-slate-500">
                    Gérez les permissions des utilisateurs d’EventPredict.
                </p>
            </div>
        </div>
    </div>

    {{-- Formulaire --}}
    <div class="mx-auto max-w-3xl">
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-6 py-5">
                <div>
                    <h2 class="font-bold text-slate-800">
                        Nouvelle attribution
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Les champs marqués d’un astérisque sont obligatoires.
                    </p>
                </div>

                <span class="rounded-full bg-brand-50 px-3 py-1 text-xs font-bold text-brand-700">
                    Nouveau
                </span>
            </div>

            <div class="p-6">
                <form method="POST" action="{{ route('utilisateur-roles.store') }}">
                    @csrf

                    @include('utilisateur_roles._form')
                </form>
            </div>

        </div>

        <div class="mt-4 flex items-start gap-3 rounded-xl bg-slate-100 p-4 text-sm text-slate-600">
            <i class="fa-solid fa-circle-info mt-0.5 text-brand-600"></i>
            <p>
                Attribuez uniquement les rôles nécessaires aux responsabilités de chaque compte.
            </p>
        </div>
    </div>

</div>

@endsection
