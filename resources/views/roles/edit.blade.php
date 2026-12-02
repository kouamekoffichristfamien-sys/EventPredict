
@extends('layouts.app')

@section('title', 'Modifier un rôle — EventPredict')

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
        <span class="mb-3 inline-flex items-center gap-2 rounded-full bg-amber-100 px-3 py-1 text-xs font-bold tracking-wide text-amber-700">
            <i class="fa-solid fa-pen-to-square"></i>
            MODIFICATION
        </span>

        <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
            Modifier le rôle
        </h1>

        <p class="mt-2 text-sm leading-relaxed text-slate-500">
            Mettez à jour les informations du rôle
            <strong class="text-slate-700">{{ $role->libelle_role }}</strong>.
        </p>
    </div>

    {{-- Formulaire --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="flex items-center gap-4 border-b border-slate-100 bg-slate-50/70 px-6 py-5 sm:px-8">

            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-xl text-amber-700">
                <i class="fa-solid fa-pen-to-square"></i>
            </div>

            <div>
                <h2 class="font-bold text-slate-900">Informations du rôle</h2>
                <p class="mt-1 text-xs text-slate-500">
                    Identifiant : #{{ $role->id_role }}
                </p>
            </div>
        </div>

        <div class="p-6 sm:p-8">

            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 p-4" role="alert">
                    <div class="mb-2 flex items-center gap-2 font-semibold text-rose-800">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        Vérifiez les informations saisies.
                    </div>

                    <ul class="list-inside list-disc space-y-1 text-sm text-rose-700">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('roles.update', $role->id_role) }}">
                @csrf
                @method('PUT')

                @include('roles._form')
            </form>

        </div>
    </div>

</div>

@endsection
