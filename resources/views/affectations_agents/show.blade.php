
@extends('layouts.app')

@section('title', 'Détails de l’affectation | EventPredict')

@section('header')
    <div class="flex items-center gap-3">
        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-purple-100 text-purple-700">
            <i class="fa-solid fa-address-card text-lg"></i>
        </div>
        <div>
            <h1 class="text-xl font-bold text-slate-900">
                Détails de l’affectation
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Informations sur l’agent et l’événement associé
            </p>
        </div>
    </div>

    <a
        href="{{ route('affectations-agents.index') }}"
        class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50"
    >
        <i class="fa-solid fa-arrow-left"></i>
        <span class="hidden sm:inline">Retour à la liste</span>
        <span class="sm:hidden">Retour</span>
    </a>
@endsection

@section('content')
<div class="mx-auto max-w-4xl space-y-6">

    {{-- Présentation --}}
    <div class="overflow-hidden rounded-2xl bg-gradient-to-r from-purple-900 via-purple-800 to-fuchsia-900 p-6 text-white shadow-sm sm:p-8">
        <div class="flex flex-col gap-5 sm:flex-row sm:items-center">
            <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl border border-white/20 bg-white/10 text-2xl">
                <i class="fa-solid fa-user-shield"></i>
            </div>

            <div class="min-w-0 flex-1">
                <p class="text-sm font-medium text-purple-200">
                    Agent de contrôle affecté
                </p>
                <h2 class="mt-1 break-words text-2xl font-extrabold">
                    {{ $affectation->agent->nom ?? 'Agent inconnu' }}
                    {{ $affectation->agent->prenom ?? '' }}
                </h2>
                <p class="mt-2 text-sm text-purple-100">
                    Événement :
                    <span class="font-semibold text-white">
                        {{ $affectation->evenement->titre ?? 'Événement inconnu' }}
                    </span>
                </p>
            </div>

            <span class="inline-flex w-fit items-center gap-2 rounded-full border border-emerald-300/30 bg-emerald-400/15 px-3 py-2 text-xs font-semibold text-emerald-100">
                <i class="fa-solid fa-circle-check"></i>
                Affectation enregistrée
            </span>
        </div>
    </div>

    {{-- Informations --}}
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

        {{-- Agent --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center gap-3 border-b border-slate-100 px-5 py-4">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-purple-50 text-purple-600">
                    <i class="fa-solid fa-user"></i>
                </div>
                <div>
                    <h3 class="font-bold text-slate-900">Agent de contrôle</h3>
                    <p class="text-xs text-slate-500">Informations de l’utilisateur</p>
                </div>
            </div>

            <dl class="divide-y divide-slate-100 px-5">
                <div class="py-4">
                    <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">
                        Identifiant
                    </dt>
                    <dd class="mt-1 font-semibold text-slate-800">
                        #{{ $affectation->id_utilisateur }}
                    </dd>
                </div>

                <div class="py-4">
                    <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">
                        Nom complet
                    </dt>
                    <dd class="mt-1 font-semibold text-slate-800">
                        {{ $affectation->agent->nom ?? 'Non renseigné' }}
                        {{ $affectation->agent->prenom ?? '' }}
                    </dd>
                </div>

                <div class="py-4">
                    <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">
                        Rôle attendu
                    </dt>
                    <dd class="mt-2">
                        <span class="inline-flex items-center gap-2 rounded-full bg-purple-50 px-3 py-1.5 text-xs font-semibold text-purple-700">
                            <i class="fa-solid fa-shield-halved"></i>
                            Agent de contrôle
                        </span>
                    </dd>
                </div>
            </dl>
        </div>

        {{-- Événement --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center gap-3 border-b border-slate-100 px-5 py-4">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-fuchsia-50 text-fuchsia-600">
                    <i class="fa-solid fa-calendar-days"></i>
                </div>
                <div>
                    <h3 class="font-bold text-slate-900">Événement associé</h3>
                    <p class="text-xs text-slate-500">Informations de l’événement</p>
                </div>
            </div>

            <dl class="divide-y divide-slate-100 px-5">
                <div class="py-4">
                    <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">
                        Identifiant
                    </dt>
                    <dd class="mt-1 font-semibold text-slate-800">
                        #{{ $affectation->id_evenement }}
                    </dd>
                </div>

                <div class="py-4">
                    <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">
                        Titre
                    </dt>
                    <dd class="mt-1 font-semibold text-slate-800">
                        {{ $affectation->evenement->titre ?? 'Non renseigné' }}
                    </dd>
                </div>

                <div class="py-4">
                    <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">
                        Lieu
                    </dt>
                    <dd class="mt-1 flex items-start gap-2 text-sm text-slate-700">
                        <i class="fa-solid fa-location-dot mt-1 text-slate-400"></i>
                        <span>{{ $affectation->evenement->lieu ?? 'Non renseigné' }}</span>
                    </dd>
                </div>

                <div class="py-4">
                    <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">
                        Date de début
                    </dt>
                    <dd class="mt-1 flex items-center gap-2 text-sm text-slate-700">
                        <i class="fa-regular fa-calendar text-slate-400"></i>
                        @if ($affectation->evenement?->date_debut)
                            {{ \Carbon\Carbon::parse($affectation->evenement->date_debut)->format('d/m/Y à H:i') }}
                        @else
                            Non renseignée
                        @endif
                    </dd>
                </div>
            </dl>
        </div>
    </div>

    {{-- Historique --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
        <div class="flex items-start gap-4">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                <i class="fa-solid fa-clock-rotate-left text-lg"></i>
            </div>

            <div class="flex-1">
                <h3 class="font-bold text-slate-900">Historique de l’affectation</h3>
                <p class="mt-1 text-sm text-slate-500">
                    Date à laquelle l’affectation a été enregistrée dans le système.
                </p>

                <p class="mt-3 font-semibold text-slate-800">
                    @if ($affectation->date_affectation)
                        {{ \Carbon\Carbon::parse($affectation->date_affectation)->format('d/m/Y à H:i') }}
                    @else
                        Date non renseignée
                    @endif
                </p>
            </div>
        </div>
    </div>

    {{-- Actions --}}
    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-between">
        <a
            href="{{ route('affectations-agents.index') }}"
            class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50"
        >
            <i class="fa-solid fa-arrow-left"></i>
            Retour à la liste
        </a>

        <div class="flex flex-col gap-3 sm:flex-row">
            <a
                href="{{ route('affectations-agents.edit', [
                    'evenement' => $affectation->id_evenement,
                    'agent' => $affectation->id_utilisateur
                ]) }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-amber-500 px-5 py-3 text-sm font-semibold text-white transition hover:bg-amber-600"
            >
                <i class="fa-solid fa-pen-to-square"></i>
                Modifier
            </a>

            <form
                action="{{ route('affectations-agents.destroy', [
                    'evenement' => $affectation->id_evenement,
                    'agent' => $affectation->id_utilisateur
                ]) }}"
                method="POST"
                onsubmit="return confirm('Voulez-vous vraiment supprimer cette affectation ? Cette action est définitive.');"
            >
                @csrf
                @method('DELETE')

                <button
                    type="submit"
                    class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-rose-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-rose-700"
                >
                    <i class="fa-solid fa-trash"></i>
                    Supprimer
                </button>
            </form>
        </div>
    </div>

</div>
@endsection
