{{-- resources/views/controles_billets/show.blade.php --}}

@extends('layouts.app')

@section('title', 'Détail du contrôle - EventPredict')

@section('header')
    <div>
        <p class="mb-1 text-sm font-bold uppercase tracking-wider text-brand-600">
            Historique de sécurité
        </p>
        <h1 class="text-2xl font-extrabold text-slate-900 md:text-3xl">
            Détail du contrôle #{{ $controle->id_controle }}
        </h1>
        <p class="mt-1 text-sm text-slate-500">
            Consultez les informations relatives à cette vérification.
        </p>
    </div>
@endsection

@section('content')

@php
    $accepte = $controle->resultat_controle === 'accepte';
@endphp

<div class="mx-auto max-w-4xl space-y-6">

    {{-- Résultat principal --}}
    <div class="overflow-hidden rounded-3xl shadow-lg
        {{ $accepte ? 'bg-gradient-to-r from-emerald-800 to-teal-700' : 'bg-gradient-to-r from-rose-800 to-red-700' }}">

        <div class="p-6 text-white md:p-8">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">

                <div class="flex items-center gap-4">
                    <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-white/15">
                        <i class="fa-solid {{ $accepte ? 'fa-circle-check' : 'fa-circle-xmark' }} text-3xl"></i>
                    </div>

                    <div>
                        <p class="text-sm font-semibold text-white/75">
                            Résultat de la vérification
                        </p>
                        <h2 class="mt-1 text-2xl font-extrabold md:text-3xl">
                            {{ $accepte ? 'Billet accepté' : 'Billet refusé' }}
                        </h2>
                        <p class="mt-2 text-sm text-white/80">
                            Contrôle #{{ $controle->id_controle }}
                        </p>
                    </div>
                </div>

                <span class="inline-flex w-fit items-center gap-2 rounded-full bg-white/15 px-4 py-2 text-sm font-bold text-white">
                    <i class="fa-solid {{ $accepte ? 'fa-check' : 'fa-ban' }}"></i>
                    {{ $accepte ? 'Accepté' : 'Refusé' }}
                </span>

            </div>
        </div>
    </div>

    {{-- Informations détaillées --}}
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

        {{-- Billet --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

            <div class="mb-5 flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-purple-50 text-brand-600">
                    <i class="fa-solid fa-ticket text-lg"></i>
                </div>
                <div>
                    <h2 class="font-extrabold text-slate-900">Informations du billet</h2>
                    <p class="text-xs text-slate-500">Billet contrôlé</p>
                </div>
            </div>

            <dl class="divide-y divide-slate-100">

                <div class="flex items-center justify-between gap-4 py-4">
                    <dt class="text-sm text-slate-500">Identifiant du billet</dt>
                    <dd class="font-bold text-slate-900">
                        @if($controle->billet)
                            #{{ $controle->billet->id_billet }}
                        @else
                            —
                        @endif
                    </dd>
                </div>
                <div class="flex flex-col gap-2 py-4">
    <dt class="text-sm text-slate-500">Empreinte du QR Code</dt>
    <dd class="break-all font-mono text-xs font-semibold text-slate-700">
        {{ $controle->token_hash ?? 'Non disponible' }}
    </dd>
</div>

                <div class="flex items-center justify-between gap-4 py-4">
                    <dt class="text-sm text-slate-500">Statut actuel</dt>
                    <dd>
                        @if($controle->billet)
                            @if($controle->billet->statut_billet === 'valide')
                                <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">
                                    Valide
                                </span>
                            @elseif($controle->billet->statut_billet === 'utilise')
                                <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-bold text-amber-700">
                                    Utilisé
                                </span>
                            @else
                                <span class="rounded-full bg-rose-50 px-3 py-1 text-xs font-bold text-rose-700">
                                    {{ ucfirst($controle->billet->statut_billet ?? 'Inconnu') }}
                                </span>
                            @endif
                        @else
                            <span class="text-sm text-slate-400">Billet introuvable</span>
                        @endif
                    </dd>
                </div>

            </dl>
        </div>

        {{-- Agent et date --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

            <div class="mb-5 flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-fuchsia-50 text-fuchsia-600">
                    <i class="fa-solid fa-user-shield text-lg"></i>
                </div>
                <div>
                    <h2 class="font-extrabold text-slate-900">Informations du contrôle</h2>
                    <p class="text-xs text-slate-500">Agent et horodatage</p>
                </div>
            </div>

            <dl class="divide-y divide-slate-100">

                <div class="flex items-center justify-between gap-4 py-4">
                    <dt class="text-sm text-slate-500">Agent</dt>
                    <dd class="text-right text-sm font-bold text-slate-900">
                        @if($controle->agent)
                            {{ $controle->agent->nom ?? '' }}
                            {{ $controle->agent->prenom ?? '' }}
                        @else
                            Agent inconnu
                        @endif
                    </dd>
                </div>

                <div class="flex items-center justify-between gap-4 py-4">
                    <dt class="text-sm text-slate-500">Date</dt>
                    <dd class="text-right text-sm font-semibold text-slate-900">
                        {{ $controle->date_controle
                            ? \Illuminate\Support\Carbon::parse($controle->date_controle)->format('d/m/Y')
                            : '—' }}
                    </dd>
                </div>

                <div class="flex items-center justify-between gap-4 py-4">
                    <dt class="text-sm text-slate-500">Heure</dt>
                    <dd class="text-sm font-semibold text-slate-900">
                        {{ $controle->date_controle
                            ? \Illuminate\Support\Carbon::parse($controle->date_controle)->format('H:i:s')
                            : '—' }}
                    </dd>
                </div>

            </dl>
        </div>

    </div>

    {{-- Commentaire --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex items-start gap-4">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-600">
                <i class="fa-solid fa-comment-dots text-lg"></i>
            </div>

            <div class="min-w-0 flex-1">
                <h2 class="font-extrabold text-slate-900">Commentaire du contrôle</h2>
                <p class="mt-3 whitespace-pre-line break-words text-sm leading-7 text-slate-600">
                    {{ $controle->commentaire ?: 'Aucun commentaire n’a été enregistré pour ce contrôle.' }}
                </p>
            </div>
        </div>
    </div>

    {{-- Actions --}}
    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-between">

        <a href="{{ route('controles-billets.index') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
            <i class="fa-solid fa-arrow-left"></i>
            Retour à l'historique
        </a>

        <a href="{{ route('controles-billets.create') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-brand-700">
            <i class="fa-solid fa-qrcode"></i>
            Contrôler un autre billet
        </a>

    </div>

</div>

@endsection

