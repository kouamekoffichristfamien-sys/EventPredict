@extends('layouts.app')

@section('title', 'Journal d’audit | EventPredict')

@section('content')

<div class="space-y-8">

    {{-- EN-TÊTE DE LA PAGE --}}
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-purple-950 via-purple-900 to-fuchsia-900 px-8 py-9 shadow-xl">
        <div class="absolute -right-10 -top-16 h-64 w-64 rounded-full bg-purple-500/10"></div>
        <div class="absolute -right-2 -bottom-32 h-64 w-64 rounded-full bg-fuchsia-400/10"></div>

        <div class="relative z-10 flex flex-col justify-between gap-6 md:flex-row md:items-center">
            <div>
                <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-2 text-xs font-semibold uppercase tracking-wider text-purple-100">
                    <i class="fa-solid fa-shield-halved"></i>
                    Administration & sécurité
                </div>

                <h1 class="text-3xl font-extrabold tracking-tight text-white md:text-4xl">
                    Journal d'audit
                </h1>

                <p class="mt-3 max-w-xl text-sm leading-6 text-purple-100/80 md:text-base">
                    Consultez et analysez l'historique des actions effectuées
                    par les utilisateurs sur la plateforme EventPredict.
                </p>
            </div>

            <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-2xl border border-white/20 bg-white/10 text-white shadow-lg backdrop-blur-sm">
                <i class="fa-solid fa-clipboard-list text-4xl"></i>
            </div>
        </div>
    </div>


    {{-- INFORMATIONS SUR LE JOURNAL --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

        <div class="rounded-2xl border border-purple-100 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-purple-50 text-purple-600">
                    <i class="fa-solid fa-database text-xl"></i>
                </div>
                <div>
                    <p class="font-bold text-slate-2000">Traces affichées</p>
                    <p class="mt-1 text-2xl font-extrabold text-slate-800">
                        {{ $journaux->total() }}
                    </p>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-fuchsia-100 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-fuchsia-50 text-fuchsia-600">
                    <i class="fa-solid fa-filter-circle-dollar text-xl"></i>
                </div>
                <div>
                    <p class="font-bold text-slate-2000">Résultats par page</p>
                    <p class="mt-1 text-2xl font-extrabold text-slate-800">
                        {{ $journaux->count() }}
                    </p>
                </div>
            </div>
        </div>

    </div>


    {{-- SECTION FILTRES --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="flex items-center gap-3 border-b border-slate-100 px-6 py-5">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-purple-50 text-purple-600">
                <i class="fa-solid fa-sliders"></i>
            </div>

            <div>
                <h2 class="font-bold text-slate-2000">Filtrer les activités</h2>
                <p class="mt-1 text-xs text-slate-500">
                    Affinez votre recherche selon vos critères.
                </p>
            </div>
        </div>

        <div class="p-6">

            <form method="GET" action="{{ route('journal-audit.index') }}">

                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">

                    {{-- UTILISATEUR --}}
                    <div>
                        <label for="utilisateur" class="mb-2 block text-sm font-semibold text-slate-700">
                            <i class="fa-solid fa-user mr-2 text-purple-500"></i>
                            Utilisateur
                        </label>

                        <select id="utilisateur" name="utilisateur"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-purple-500 focus:bg-white focus:ring-4 focus:ring-purple-100">
                            <option value="">Tous les utilisateurs</option>

                            @foreach($utilisateurs as $utilisateur)
                                <option value="{{ $utilisateur->id }}"
                                    @selected(request('utilisateur') == $utilisateur->id)>
                                    {{ $utilisateur->nom }} {{ $utilisateur->prenom }}
                                </option>
                            @endforeach
                        </select>
                    </div>


                    {{-- RÔLE --}}
                    <div>
                        <label for="role" class="mb-2 block text-sm font-semibold text-slate-700">
                            <i class="fa-solid fa-user-tag mr-2 text-purple-500"></i>
                            Rôle
                        </label>

                        <select id="role" name="role"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-purple-500 focus:bg-white focus:ring-4 focus:ring-purple-100">

                            <option value="">Tous les rôles</option>

                            @foreach(['administrateur', 'organisateur', 'client', 'agent_controle'] as $role)
                                <option value="{{ $role }}"
                                    @selected(request('role') == $role)>
                                    {{ ucfirst(str_replace('_', ' ', $role)) }}
                                </option>
                            @endforeach

                        </select>
                    </div>


                    {{-- MODULE --}}
                    <div>
                        <label for="module" class="mb-2 block text-sm font-semibold text-slate-700">
                            <i class="fa-solid fa-cubes mr-2 text-purple-500"></i>
                            Module
                        </label>

                        <select id="module" name="module"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-purple-500 focus:bg-white focus:ring-4 focus:ring-purple-100">

                            <option value="">Tous les modules</option>

                            @foreach($modules as $module)
                                <option value="{{ $module }}"
                                    @selected(request('module') == $module)>
                                    {{ ucfirst($module) }}
                                </option>
                            @endforeach

                        </select>
                    </div>


                    {{-- ACTION --}}
                    <div>
                        <label for="action" class="mb-2 block text-sm font-semibold text-slate-700">
                            <i class="fa-solid fa-bolt mr-2 text-purple-500"></i>
                            Type d'action
                        </label>

                        <select id="action" name="action"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-purple-500 focus:bg-white focus:ring-4 focus:ring-purple-100">

                            <option value="">Toutes les actions</option>

                            <option value="creation" @selected(request('action') == 'creation')>
                                Création
                            </option>

                            <option value="modification" @selected(request('action') == 'modification')>
                                Modification
                            </option>

                            <option value="suppression" @selected(request('action') == 'suppression')>
                                Suppression
                            </option>

                        </select>
                    </div>


                    {{-- DATE DE DÉBUT --}}
                    <div>
                        <label for="date_debut" class="mb-2 block text-sm font-semibold text-slate-700">
                            <i class="fa-regular fa-calendar mr-2 text-purple-500"></i>
                            Date de début
                        </label>

                        <input type="date" id="date_debut" name="date_debut"
                            value="{{ request('date_debut') }}"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-purple-500 focus:bg-white focus:ring-4 focus:ring-purple-100">
                    </div>


                    {{-- DATE DE FIN --}}
                    <div>
                        <label for="date_fin" class="mb-2 block text-sm font-semibold text-slate-700">
                            <i class="fa-regular fa-calendar-check mr-2 text-purple-500"></i>
                            Date de fin
                        </label>

                        <input type="date" id="date_fin" name="date_fin"
                            value="{{ request('date_fin') }}"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-purple-500 focus:bg-white focus:ring-4 focus:ring-purple-100">
                    </div>

                </div>


                {{-- BOUTONS --}}
                <div class="mt-6 flex flex-col gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">

                    <a href="{{ route('journal-audit.index') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-600 transition hover:border-slate-300 hover:bg-slate-50">
                        <i class="fa-solid fa-rotate-left"></i>
                        Réinitialiser
                    </a>

                    <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-purple-600 to-fuchsia-600 px-6 py-3 text-sm font-bold text-white shadow-md shadow-purple-200 transition hover:-translate-y-0.5 hover:from-purple-700 hover:to-fuchsia-700 hover:shadow-lg">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        Appliquer les filtres
                    </button>

                </div>

            </form>
        </div>
    </div>


    {{-- TABLEAU DU JOURNAL --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="flex flex-col justify-between gap-3 border-b border-slate-100 px-6 py-5 sm:flex-row sm:items-center">

            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-fuchsia-50 text-fuchsia-600">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>

                <div>
                    <h2 class="font-bold text-slate-800">Historique des activités</h2>
                    <p class="mt-1 text-xs text-slate-500">
                        Suivi des opérations enregistrées sur la plateforme.
                    </p>
                </div>
            </div>

            <span class="inline-flex w-fit items-center gap-2 rounded-full bg-purple-50 px-4 py-2 text-xs font-bold text-purple-700">
                <i class="fa-solid fa-list-check"></i>
                {{ $journaux->total() }} trace(s)
            </span>

        </div>


        <div class="overflow-x-auto">

            <table class="w-full min-w-[1050px] text-left">

                <thead class="bg-slate-50">
                    <tr class="text-xs font-bold uppercase tracking-wider text-slate-500">

                        <th class="px-6 py-4">Date et heure</th>
                        <th class="px-6 py-4">Utilisateur</th>
                        <th class="px-6 py-4">Rôle</th>
                        <th class="px-6 py-4">Action</th>
                        <th class="px-6 py-4">Module</th>
                        <th class="px-6 py-4">Description</th>
                        <th class="px-6 py-4">Adresse IP</th>
                        <th class="px-6 py-4 text-center">Détails</th>

                    </tr>
                </thead>


                <tbody class="divide-y divide-slate-100">

                    @forelse($journaux as $journal)

                        <tr class="transition hover:bg-purple-50/40">

                            {{-- DATE --}}
                            <td class="whitespace-nowrap px-6 py-5">
                                <div class="flex items-center gap-2 text-sm font-semibold text-slate-700">
                                    <i class="fa-regular fa-calendar text-purple-500"></i>
                                    {{ $journal->date_action?->format('d/m/Y') ?? 'Date inconnue' }}
                                </div>

                                <div class="mt-1 pl-6 text-xs text-slate-400">
                                    {{ $journal->date_action?->format('H:i:s') ?? '--:--:--' }}
                                </div>
                            </td>


                            {{-- UTILISATEUR --}}
                            <td class="px-6 py-5">
                                <div class="flex items-center gap-3">

                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-purple-500 to-fuchsia-600 text-sm font-bold text-white shadow-sm">
                                        @if($journal->utilisateur)
                                            {{ strtoupper(substr($journal->utilisateur->prenom ?? $journal->utilisateur->nom, 0, 1)) }}
                                        @else
                                            <i class="fa-solid fa-user-slash"></i>
                                        @endif
                                    </div>

                                    <div>
                                        <p class="whitespace-nowrap text-sm font-bold text-slate-800">
                                            @if($journal->utilisateur)
                                                {{ $journal->utilisateur->nom }}
                                                {{ $journal->utilisateur->prenom }}
                                            @else
                                                Utilisateur supprimé
                                            @endif
                                        </p>

                                        <p class="mt-1 text-xs text-slate-400">
                                            ID : {{ $journal->id_utilisateur ?? 'N/A' }}
                                        </p>
                                    </div>

                                </div>
                            </td>


                            {{-- RÔLE --}}
                            <td class="px-6 py-5">
                                @if($journal->role_utilisateur)
                                    <span class="inline-flex whitespace-nowrap rounded-lg bg-fuchsia-50 px-3 py-1.5 text-xs font-semibold text-fuchsia-700">
                                        {{ collect(explode(',', $journal->role_utilisateur))
    ->map(fn($role) => ucfirst(str_replace('_', ' ', trim($role))))
    ->implode(' / ') }}
                                    </span>
                                @else
                                    <span class="text-xs text-slate-400">Inconnu</span>
                                @endif
                            </td>


                            {{-- ACTION --}}
                            <td class="px-6 py-5">
                                @php
                                    $actionStyle = match($journal->action) {
                                        'creation' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
                                        'modification' => 'bg-amber-50 text-amber-700 ring-amber-200',
                                        'suppression' => 'bg-rose-50 text-rose-700 ring-rose-200',
                                        default => 'bg-slate-100 text-slate-600 ring-slate-200',
                                    };

                                    $actionIcon = match($journal->action) {
                                        'creation' => 'fa-plus-circle',
                                        'modification' => 'fa-pen-to-square',
                                        'suppression' => 'fa-trash-can',
                                        default => 'fa-circle-info',
                                    };
                                @endphp

                                <span class="inline-flex items-center gap-2 whitespace-nowrap rounded-lg px-3 py-1.5 text-xs font-bold ring-1 {{ $actionStyle }}">
                                    <i class="fa-solid {{ $actionIcon }}"></i>
                                    {{ ucfirst($journal->action) }}
                                </span>
                            </td>


                            {{-- MODULE --}}
                            <td class="px-6 py-5">
                                <span class="inline-flex items-center gap-2 whitespace-nowrap text-sm font-semibold text-slate-700">
                                    <i class="fa-solid fa-cube text-purple-400"></i>
                                    {{ ucfirst($journal->module) }}
                                </span>
                            </td>


                            {{-- DESCRIPTION --}}
                            <td class="max-w-xs px-6 py-5">
                                <p class="text-sm leading-6 text-slate-600">
                                    {{ $journal->description ?: 'Aucune description disponible' }}
                                </p>
                            </td>


                            {{-- ADRESSE IP --}}
                            <td class="whitespace-nowrap px-6 py-5">
                                <span class="rounded-lg bg-slate-100 px-3 py-2 font-mono text-xs text-slate-600">
                                    {{ $journal->adresse_ip ?? 'Non disponible' }}
                                </span>
                            </td>


                            {{-- DÉTAILS --}}
<td class="whitespace-nowrap px-6 py-5 text-center">
    <a href="{{ route('journal-audit.show', $journal->id_audit) }}"
       class="inline-flex items-center gap-2 rounded-xl border border-purple-200 bg-purple-50 px-4 py-2.5 text-xs font-bold text-purple-700 transition hover:border-purple-300 hover:bg-purple-100">

        <i class="fa-solid fa-eye"></i>
        Consulter
    </a>
</td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="px-6 py-16 text-center">

                                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                                    <i class="fa-solid fa-folder-open text-3xl"></i>
                                </div>

                                <h3 class="mt-4 text-base font-bold text-slate-700">
                                    Aucune trace trouvée
                                </h3>

                                <p class="mt-2 text-sm text-slate-400">
                                    Aucune activité ne correspond aux critères sélectionnés.
                                </p>

                                <a href="{{ route('journal-audit.index') }}"
                                    class="mt-5 inline-flex items-center gap-2 rounded-xl bg-purple-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-purple-700">
                                    <i class="fa-solid fa-rotate-left"></i>
                                    Effacer les filtres
                                </a>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- PAGINATION --}}
        @if($journaux->hasPages())
            <div class="border-t border-slate-100 bg-slate-50/70 px-6 py-5">
                <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

                    <p class="text-sm text-slate-500">
                        Affichage de
                        <span class="font-bold text-slate-800">{{ $journaux->firstItem() }}</span>
                        à
                        <span class="font-bold text-slate-800">{{ $journaux->lastItem() }}</span>
                        sur
                        <span class="font-bold text-slate-800">{{ $journaux->total() }}</span>
                        résultats
                    </p>

                    <div>
                        {{ $journaux->links() }}
                    </div>

                </div>
            </div>
        @endif

    </div>

    {{-- NOTE DE SÉCURITÉ --}}
    <div class="flex items-start gap-4 rounded-2xl border border-purple-100 bg-purple-50/70 p-5">
        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-purple-100 text-purple-700">
            <i class="fa-solid fa-shield-halved text-lg"></i>
        </div>

        <div>
            <h3 class="text-sm font-bold text-purple-900">Journal de traçabilité</h3>
            <p class="mt-1 text-sm leading-6 text-purple-800/80">
                Ces informations permettent de suivre les opérations effectuées
                sur EventPredict et de faciliter les contrôles de sécurité.
                Le journal est consultable en lecture seule depuis cette interface.
            </p>
        </div>
    </div>

</div>

@endsection
