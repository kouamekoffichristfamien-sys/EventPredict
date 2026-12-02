@extends('layouts.app')

@section('title', 'Détail de la prédiction — EventPredict')

@section('content')
<div class="mx-auto max-w-5xl space-y-7">

    {{-- Navigation --}}
    <div>
        <a href="{{ route('predictions.index') }}"
           class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 transition hover:text-purple-700">
            <i class="fa-solid fa-arrow-left"></i>
            Retour à l'historique
        </a>
    </div>

    {{-- En-tête --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <p class="mb-2 text-xs font-bold uppercase tracking-widest text-purple-700">
                EventPredict · Analyse IA
            </p>
            <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">
                Détail de la prédiction
            </h1>
            <p class="mt-2 text-sm text-slate-500">
                Référence #{{ $prediction->id_prediction }}
            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('predictions.edit', $prediction->id_prediction) }}"
               class="inline-flex items-center gap-2 rounded-xl bg-purple-700 px-4 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-purple-800">
                <i class="fa-solid fa-pen-to-square"></i>
                Modifier
            </a>

            <form method="POST"
                  action="{{ route('predictions.destroy', $prediction->id_prediction) }}"
                  onsubmit="return confirm('Veux-tu vraiment supprimer cette prédiction ?')">
                @csrf
                @method('DELETE')

                <button type="submit"
                        class="inline-flex items-center gap-2 rounded-xl border border-rose-200 bg-white px-4 py-3 text-sm font-bold text-rose-600 transition hover:bg-rose-50">
                    <i class="fa-solid fa-trash"></i>
                    Supprimer
                </button>
            </form>
        </div>
    </div>

    {{-- Messages --}}
    @if(session('success'))
        <div class="flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-800">
            <i class="fa-solid fa-circle-check text-lg"></i>
            <p class="text-sm font-medium">{{ session('success') }}</p>
        </div>
    @endif

    @if(session('error'))
        <div class="flex items-center gap-3 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-rose-800">
            <i class="fa-solid fa-circle-exclamation text-lg"></i>
            <p class="text-sm font-medium">{{ session('error') }}</p>
        </div>
    @endif

    {{-- Résultat principal --}}
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-purple-950 via-purple-900 to-fuchsia-900 p-6 text-white shadow-xl shadow-purple-950/15 sm:p-9">
        <div class="pointer-events-none absolute -right-16 -top-16 h-64 w-64 rounded-full bg-purple-400/10"></div>
        <div class="pointer-events-none absolute -bottom-24 right-1/3 h-48 w-48 rounded-full bg-fuchsia-400/10"></div>

        <div class="relative grid grid-cols-1 items-center gap-8 md:grid-cols-2">
            <div>
                <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1.5 text-xs font-semibold text-purple-100">
                    <i class="fa-solid fa-calendar-check"></i>
                    Événement analysé
                </div>

                <h2 class="text-2xl font-extrabold leading-snug sm:text-3xl">
                    {{ $prediction->evenement->titre ?? 'Événement supprimé' }}
                </h2>

                <div class="mt-4 space-y-2 text-sm text-purple-100">
                    <p class="flex items-center gap-2">
                        <i class="fa-regular fa-clock w-4"></i>

                        @if($prediction->date_prediction)
                            {{ $prediction->date_prediction->format('d/m/Y à H:i') }}
                        @else
                            Date non disponible
                        @endif
                    </p>

                    <p class="flex items-center gap-2">
                        <i class="fa-solid fa-fingerprint w-4"></i>
                        Référence : #{{ $prediction->id_prediction }}
                    </p>
                </div>
            </div>

            <div class="rounded-2xl border border-white/15 bg-white/10 p-6 backdrop-blur-sm sm:p-7">
                <div class="flex items-center gap-2 text-sm font-semibold text-purple-100">
                    <i class="fa-solid fa-users"></i>
                    Nombre estimé
                </div>

                <div class="mt-4 break-words text-5xl font-extrabold tracking-tight sm:text-6xl">
                    {{ number_format($prediction->nombre_estime, 0, ',', ' ') }}
                </div>

                <p class="mt-3 text-sm text-purple-100">
                    Participants ou billets estimés
                </p>

                <div class="mt-5 border-t border-white/15 pt-4">
                    <p class="text-xs text-purple-200">Modèle utilisé</p>
                    <p class="mt-1 font-bold">
                        {{ $prediction->modele_utilise }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Informations du modèle --}}
    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

        <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
            <div class="flex items-center gap-3 border-b border-slate-100 px-5 py-4">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-fuchsia-50 text-fuchsia-700">
                    <i class="fa-solid fa-microchip"></i>
                </div>
                <div>
                    <h2 class="font-bold text-slate-900">Modèle d'intelligence artificielle</h2>
                    <p class="text-xs text-slate-500">Identification du modèle</p>
                </div>
            </div>

            <div class="divide-y divide-slate-100 px-5">
                <div class="flex items-start justify-between gap-4 py-4">
                    <span class="text-sm text-slate-500">Nom du modèle</span>
                    <span class="text-right text-sm font-bold text-slate-800">
                        {{ $prediction->modele_utilise }}
                    </span>
                </div>

                <div class="flex items-start justify-between gap-4 py-4">
                    <span class="text-sm text-slate-500">Version</span>

                    @if($prediction->version_modele)
                        <span class="rounded-lg bg-fuchsia-50 px-3 py-1 text-xs font-bold text-fuchsia-700">
                            {{ $prediction->version_modele }}
                        </span>
                    @else
                        <span class="text-sm text-slate-400">Non renseignée</span>
                    @endif
                </div>
            </div>
        </section>

        {{-- Paramètres utilisés --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
            <div class="flex items-center gap-3 border-b border-slate-100 px-5 py-4">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-50 text-orange-700">
                    <i class="fa-solid fa-sliders"></i>
                </div>
                <div>
                    <h2 class="font-bold text-slate-900">Paramètres utilisés</h2>
                    <p class="text-xs text-slate-500">Valeurs associées à la prédiction</p>
                </div>
            </div>

            <div class="divide-y divide-slate-100 px-5">

                <div class="flex items-start justify-between gap-4 py-4">
                    <span class="text-sm text-slate-500">Capacité</span>
                    <span class="text-right text-sm font-bold text-slate-800">
                        @if($prediction->capacite_utilisee !== null)
                            {{ number_format($prediction->capacite_utilisee, 0, ',', ' ') }} places
                        @else
                            Non renseignée
                        @endif
                    </span>
                </div>

                <div class="flex items-start justify-between gap-4 py-4">
                    <span class="text-sm text-slate-500">Prix moyen</span>
                    <span class="text-right text-sm font-bold text-slate-800">
                        @if($prediction->prix_moyen_utilise !== null)
                            {{ number_format((float) $prediction->prix_moyen_utilise, 2, ',', ' ') }} FCFA
                        @else
                            Non renseigné
                        @endif
                    </span>
                </div>

                <div class="flex items-start justify-between gap-4 py-4">
                    <span class="text-sm text-slate-500">Jours de promotion</span>
                    <span class="text-right text-sm font-bold text-slate-800">
                        @if($prediction->jours_promo_utilises !== null)
                            {{ $prediction->jours_promo_utilises }} jour(s)
                        @else
                            Non renseignés
                        @endif
                    </span>
                </div>

            </div>
        </section>
    </div>

    {{-- Information méthodologique --}}
    <div class="flex items-start gap-3 rounded-2xl border border-purple-100 bg-purple-50 p-5">
        <i class="fa-solid fa-circle-info mt-0.5 text-purple-700"></i>
        <div>
            <h3 class="text-sm font-bold text-purple-950">À propos de cette estimation</h3>
            <p class="mt-1 text-sm leading-6 text-purple-900/80">
                Le nombre affiché correspond à la valeur enregistrée dans la base.
                Sa fiabilité dépend notamment des données d'entrée, du modèle utilisé
                et de sa validation. Cette page ne recalcule pas la prédiction.
            </p>
        </div>
    </div>

    <div class="flex justify-end pb-2">
        <a href="{{ route('predictions.index') }}"
           class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
            <i class="fa-solid fa-arrow-left"></i>
            Retour à l'historique
        </a>
    </div>

</div>
@endsection
