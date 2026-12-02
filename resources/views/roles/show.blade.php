
@extends('layouts.app')

@section('title', 'Détail du rôle — EventPredict')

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
            <i class="fa-solid fa-circle-info"></i>
            DÉTAIL DU RÔLE
        </span>

        <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
            {{ $role->libelle_role }}
        </h1>

        <p class="mt-2 text-sm text-slate-500">
            Consultez les informations de ce rôle.
        </p>
    </div>

    {{-- Détails --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-100 bg-slate-50/70 p-6 sm:p-8">

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center">

                <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-purple-100 text-2xl text-purple-700">
                    <i class="fa-solid fa-user-shield"></i>
                </div>

                <div>
                    <p class="text-sm text-slate-500">
                        Identifiant du rôle
                    </p>

                    <p class="mt-1 text-2xl font-extrabold text-slate-900">
                        #{{ $role->id_role }}
                    </p>

                    <span class="mt-2 inline-flex items-center rounded-full bg-purple-100 px-3 py-1 text-xs font-bold text-purple-700">
                        {{ $role->libelle_role }}
                    </span>
                </div>

            </div>
        </div>

        <div class="space-y-6 p-6 sm:p-8">

            {{-- Description --}}
            <div>
                <h2 class="mb-3 flex items-center gap-2 text-sm font-bold uppercase tracking-wide text-slate-500">
                    <i class="fa-solid fa-align-left text-purple-600"></i>
                    Description
                </h2>

                <p class="whitespace-pre-line text-sm leading-relaxed text-slate-700">
                    {{ $role->description ?: 'Aucune description n’a été renseignée pour ce rôle.' }}
                </p>
            </div>

            <div class="rounded-xl border border-purple-100 bg-purple-50 p-4">
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-shield-halved text-xl text-purple-600"></i>
                    <div>
                        <p class="text-sm font-semibold text-purple-900">
                            Rôle enregistré dans EventPredict
                        </p>
                        <p class="mt-1 text-xs text-purple-700">
                            {{ $role->libelle_role }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Actions --}}
            <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">

                <a href="{{ route('roles.index') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                    <i class="fa-solid fa-arrow-left"></i>
                    Retour à la liste
                </a>

                <a href="{{ route('roles.edit', $role->id_role) }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl bg-purple-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-purple-700">
                    <i class="fa-solid fa-pen-to-square"></i>
                    Modifier le rôle
                </a>

            </div>

        </div>
    </div>

</div>

@endsection
