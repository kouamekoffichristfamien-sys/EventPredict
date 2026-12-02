
@extends('layouts.app')

@section('title', 'Détail des rôles — EventPredict')

@section('content')

<div class="py-4 sm:py-6">

    {{-- Retour --}}
    <div class="mb-6">
        <a href="{{ route('utilisateur-roles.index') }}"
           class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 transition hover:text-brand-600">
            <i class="fa-solid fa-arrow-left"></i>
            Retour aux attributions
        </a>
    </div>

    {{-- En-tête --}}
    <div class="mb-8">
        <span class="text-xs font-bold uppercase tracking-widest text-brand-600">
            Fiche utilisateur
        </span>
        <h1 class="mt-1 text-2xl font-extrabold text-slate-900 sm:text-3xl">
            Détail des rôles
        </h1>
        <p class="mt-2 text-sm text-slate-500">
            Consultez les informations du compte et les permissions associées.
        </p>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-5">

        {{-- Profil utilisateur --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm lg:col-span-2">

            <div class="h-24 bg-gradient-to-r from-purple-900 via-brand-700 to-fuchsia-700"></div>

            <div class="px-6 pb-6">

                <div class="-mt-10 flex h-20 w-20 items-center justify-center rounded-2xl border-4 border-white bg-brand-100 text-3xl font-bold text-brand-700 shadow-sm">
                    {{ mb_strtoupper(mb_substr($utilisateur->prenom ?: $utilisateur->nom ?: 'U', 0, 1)) }}
                </div>

                <h2 class="mt-4 text-xl font-bold text-slate-900">
                    {{ $utilisateur->nom }} {{ $utilisateur->prenom }}
                </h2>

                <p class="mt-1 break-all text-sm text-slate-500">
                    {{ $utilisateur->email }}
                </p>

                <div class="mt-6 space-y-4">

                    <div class="border-b border-slate-100 pb-3">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                            Identifiant du compte
                        </p>
                        <p class="mt-1 font-semibold text-slate-700">
                            #{{ $utilisateur->id }}
                        </p>
                    </div>

                    <div class="border-b border-slate-100 pb-3">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                            Nombre de rôles
                        </p>
                        <p class="mt-1 font-semibold text-slate-700">
                            {{ $utilisateur->roles->count() }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                            Téléphone
                        </p>
                        <p class="mt-1 font-semibold text-slate-700">
                            {{ $utilisateur->telephone ?: 'Non renseigné' }}
                        </p>
                    </div>

                </div>

            </div>
        </div>

        {{-- Rôles --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm lg:col-span-3">

            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-6 py-5">
                <div>
                    <h2 class="font-bold text-slate-800">
                        Rôles attribués
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Les rôles associés à ce compte.
                    </p>
                </div>

                <span class="rounded-full bg-brand-50 px-3 py-1.5 text-xs font-bold text-brand-700">
                    {{ $utilisateur->roles->count() }} rôle(s)
                </span>
            </div>

            <div class="p-6">

                @forelse($utilisateur->roles as $role)

                    <div class="mb-3 flex items-start gap-4 rounded-xl border border-slate-200 p-4 transition hover:border-brand-200 hover:bg-brand-50/30">

                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                            <i class="fa-solid fa-check text-lg"></i>
                        </div>

                        <div class="min-w-0 flex-1">
                            <h3 class="font-bold text-slate-800">
                                {{ ucfirst($role->libelle_role) }}
                            </h3>

                            <p class="mt-1 text-sm leading-relaxed text-slate-500">
                                {{ $role->description ?: 'Aucune description disponible pour ce rôle.' }}
                            </p>
                        </div>

                        <span class="shrink-0 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                            Attribué
                        </span>

                    </div>

                @empty

                    <div class="py-10 text-center">
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 text-xl text-slate-400">
                            <i class="fa-solid fa-user-shield"></i>
                        </div>

                        <h3 class="mt-4 font-semibold text-slate-800">
                            Aucun rôle attribué
                        </h3>

                        <p class="mt-1 text-sm text-slate-500">
                            Ce compte ne possède actuellement aucun rôle associé.
                        </p>
                    </div>

                @endforelse

                {{-- Actions --}}
                <div class="mt-6 flex flex-wrap gap-3 border-t border-slate-100 pt-5">

                    <a href="{{ route('utilisateur-roles.index') }}"
                       class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                        Retour à la liste
                    </a>

                    <a href="{{ route('utilisateur-roles.create') }}"
                       class="inline-flex items-center gap-2 rounded-xl bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-700">
                        <i class="fa-solid fa-plus"></i>
                        Attribuer un rôle
                    </a>

                </div>

            </div>
        </div>

    </div>

</div>

@endsection
