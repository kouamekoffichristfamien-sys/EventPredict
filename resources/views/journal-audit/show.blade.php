
@extends('layouts.app')

@section('title', 'Détails de la trace | EventPredict')

@section('content')

<div class="space-y-8">

    {{-- EN-TÊTE --}}
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-purple-950 via-purple-900 to-fuchsia-900 px-8 py-8 shadow-xl">
        <div class="absolute -right-10 -top-16 h-64 w-64 rounded-full bg-purple-500/10"></div>

        <div class="relative z-10 flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
            <div>
                <div class="mb-3 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-2 text-xs font-semibold uppercase tracking-wider text-purple-100">
                    <i class="fa-solid fa-shield-halved"></i>
                    Administration & sécurité
                </div>

                <h1 class="text-3xl font-extrabold text-white">
                    Détails de l'opération
                </h1>

                <p class="mt-2 text-sm text-purple-100/80">
                    Consultation complète de la trace #{{ $journal->id_audit }}.
                </p>
            </div>

            <a href="{{ route('journal-audit.index') }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl border border-white/20 bg-white/10 px-5 py-3 text-sm font-bold text-white transition hover:bg-white/20">
                <i class="fa-solid fa-arrow-left"></i>
                Retour au journal
            </a>
        </div>
    </div>

    {{-- INFORMATIONS GÉNÉRALES --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="flex items-center gap-3 border-b border-slate-100 px-6 py-5">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-purple-50 text-purple-600">
                <i class="fa-solid fa-circle-info"></i>
            </div>

            <div>
                <h2 class="font-bold text-slate-5000">Informations générales</h2>
                <p class="mt-1 text-xs text-slate-500">Identification de l'opération enregistrée.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 p-6 sm:grid-cols-2 lg:grid-cols-3">

            <div>
                <p class="font-bold text-slate-2000">Identifiant de trace</p>
                <p class="mt-2 font-bold text-slate-800">#{{ $journal->id_audit }}</p>
            </div>

            <div>
                <p class="font-bold text-slate-2000">Type d'action</p>
                @php
                    $styles = [
                        'creation' => 'bg-emerald-50 text-emerald-700',
                        'modification' => 'bg-amber-50 text-amber-700',
                        'suppression' => 'bg-rose-50 text-rose-700',
                    ];

                    $style = $styles[$journal->action] ?? 'bg-slate-100 text-slate-600';
                @endphp

                <span class="mt-2 inline-flex rounded-lg px-3 py-1.5 text-xs font-bold {{ $style }}">
                    {{ ucfirst($journal->action) }}
                </span>
            </div>

            <div>
                <p class="font-bold text-slate-2000">Module concerné</p>
                <p class="mt-2 font-bold text-slate-800">
                    {{ ucfirst(str_replace('_', ' ', $journal->module)) }}
                </p>
            </div>

            <div>
                <p class="font-bold text-slate-2000">Identifiant de l'élément</p>
                <p class="mt-2 font-bold text-slate-800">
                    {{ $journal->id_element ?? 'Non renseigné' }}
                </p>
            </div>

            <div>
                <p class="font-bold text-slate-2000">Date de l'opération</p>
                <p class="mt-2 font-bold text-slate-800">
                    {{ $journal->date_action?->format('d/m/Y') ?? 'Inconnue' }}
                </p>
            </div>

            <div>
                <p class="font-bold text-slate-2000">Heure</p>
                <p class="mt-2 font-bold text-slate-800">
                    {{ $journal->date_action?->format('H:i:s') ?? '--:--:--' }}
                </p>
            </div>

            <div class="sm:col-span-2 lg:col-span-3">
                <p class="font-bold text-slate-2000">Description</p>
                <p class="mt-2 rounded-xl bg-slate-50 p-4 text-sm leading-6 text-slate-700">
                    {{ $journal->description ?: 'Aucune description disponible.' }}
                </p>
            </div>

        </div>
    </div>

    {{-- AUTEUR --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="flex items-center gap-3 border-b border-slate-100 px-6 py-5">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-fuchsia-50 text-fuchsia-600">
                <i class="fa-solid fa-user-shield"></i>
            </div>

            <div>
                <h2 class="font-bold text-slate-2000">Auteur de l'opération</h2>
                <p class="mt-1 text-xs text-slate-500">Informations sur l'utilisateur à l'origine de l'action.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 p-6 sm:grid-cols-2">

            <div>
                <p class="font-bold text-slate-2000">Utilisateur</p>
                <p class="mt-2 font-bold text-slate-500">
                    @if($journal->utilisateur)
                        {{ $journal->utilisateur->nom }} {{ $journal->utilisateur->prenom }}
                    @else
                        Utilisateur supprimé
                    @endif
                </p>
            </div>

            <div>
                <p class="font-bold text-slate-2000">Identifiant utilisateur</p>
                <p class="mt-2 font-bold text-slate-500">
                    {{ $journal->id_utilisateur ?? 'N/A' }}
                </p>
            </div>

            <div>
                <p class="font-bold text-slate-2000">Rôle au moment de l'action</p>
                <p class="mt-2 font-bold text-slate-500">
                    {{ $journal->role_utilisateur
                        ? collect(explode(',', $journal->role_utilisateur))
                            ->map(fn($role) => ucfirst(str_replace('_', ' ', trim($role))))
                            ->implode(' / ')
                        : 'Inconnu' }}
                </p>
            </div>

            <div>
                <p class="font-bold text-slate-2000">Adresse IP</p>
                <p class="mt-2 font-mono text-sm font-bold text-slate-500">
                    {{ $journal->adresse_ip ?? 'Non disponible' }}
                </p>
            </div>

            <div class="sm:col-span-2">
                <p class="font-bold text-slate-1000">Navigateur / Agent utilisateur</p>
                <p class="mt-2 break-all rounded-xl bg-slate-50 p-4 text-xs leading-6 text-slate-500">
                    {{ $journal->user_agent ?? 'Non disponible' }}
                </p>
            </div>

        </div>
    </div>

    
{{-- COMPARAISON DES VALEURS --}}
@php
    $anciennes = $journal->anciennes_valeurs ?? [];
    $nouvelles = $journal->nouvelles_valeurs ?? [];

    // Ne conserver que les champs dont la valeur a changé.
    $champsModifies = collect($anciennes)
        ->keys()
        ->merge(collect($nouvelles)->keys())
        ->unique()
        ->filter(function ($champ) use ($anciennes, $nouvelles) {
            return ($anciennes[$champ] ?? null) !== ($nouvelles[$champ] ?? null);
        });
@endphp

<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

    <div class="border-b border-slate-100 px-6 py-5">
        <div class="flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-purple-50 text-purple-600">
                <i class="fa-solid fa-code-compare"></i>
            </div>

            <div>
                <h2 class="font-bold text-slate-2000">Comparaison des données</h2>
                <p class="mt-1 text-xs text-slate-500">
                    Comparaison des valeurs avant et après l'opération.
                </p>
            </div>
        </div>
    </div>

    @if($journal->action === 'modification')

        <div class="overflow-x-auto">
            <table class="w-full min-w-[650px] text-left">

                <thead class="bg-slate-50">
                    <tr class="text-xs font-bold uppercase tracking-wider text-slate-2000">
                        <th class="px-6 py-4">Champ</th>
                        <th class="px-6 py-4">Ancienne valeur</th>
                        <th class="px-6 py-4">Nouvelle valeur</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($champsModifies as $champ)

                        <tr class="hover:bg-purple-50/30">

                            <td class="px-6 py-4">
                                <span class="font-semibold text-slate-700">
                                    {{ ucfirst(str_replace('_', ' ', $champ)) }}
                                </span>
                            </td>

                            <td class="px-6 py-4">
                                <span class="inline-block rounded-lg bg-rose-50 px-3 py-2 text-sm text-rose-2000">
                                    {{ is_array($anciennes[$champ] ?? null)
                                        ? json_encode($anciennes[$champ], JSON_UNESCAPED_UNICODE)
                                        : ($anciennes[$champ] ?? 'Non renseigné') }}
                                </span>
                            </td>

                            <td class="px-6 py-4">
                                <span class="inline-block rounded-lg bg-emerald-50 px-3 py-2 text-sm text-emerald-2000">
                                    {{ is_array($nouvelles[$champ] ?? null)
                                        ? json_encode($nouvelles[$champ], JSON_UNESCAPED_UNICODE)
                                        : ($nouvelles[$champ] ?? 'Non renseigné') }}
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="3" class="px-6 py-10 text-center text-sm text-slate-400">
                                Aucune différence détectée entre les valeurs enregistrées.
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

    @elseif($journal->action === 'creation' || $journal->action === 'suppression')

        @php
            $valeurs = $journal->action === 'creation'
                ? $nouvelles
                : $anciennes;
        @endphp

        <div class="overflow-x-auto">
            <table class="w-full min-w-[500px] text-left">

                <thead class="bg-slate-50">
                    <tr class="text-xs font-bold uppercase tracking-wider text-slate-500">
                        <th class="px-6 py-4">Champ</th>
                        <th class="px-6 py-4">Valeur</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($valeurs as $champ => $valeur)

                        <tr class="hover:bg-purple-50/30">
                            <td class="px-6 py-4 font-semibold text-slate-700">
                                {{ ucfirst(str_replace('_', ' ', $champ)) }}
                            </td>

                            <td class="px-6 py-4 text-sm text-slate-600">
                                {{ is_array($valeur)
                                    ? json_encode($valeur, JSON_UNESCAPED_UNICODE)
                                    : ($valeur ?? 'Non renseigné') }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="2" class="px-6 py-10 text-center text-sm text-slate-400">
                                Aucune valeur enregistrée.
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

    @endif

</div>


    {{-- NOTE DE SÉCURITÉ --}}
    <div class="flex items-start gap-4 rounded-2xl border border-purple-100 bg-purple-50/70 p-5">
        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-purple-100 text-purple-700">
            <i class="fa-solid fa-lock"></i>
        </div>

        <div>
            <h3 class="text-sm font-bold text-purple-900">Consultation en lecture seule</h3>
            <p class="mt-1 text-sm leading-6 text-purple-800/80">
                Cette trace est conservée à des fins de traçabilité et de sécurité.
                Aucune modification ou suppression n'est disponible depuis cette interface.
            </p>
        </div>
    </div>

</div>

@endsection
