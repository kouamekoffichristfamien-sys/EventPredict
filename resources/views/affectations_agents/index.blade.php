
@extends('layouts.app')

@section('title', 'Gestion des affectations | EventPredict')

@section('header')
    <div class="flex items-center gap-3">
        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-purple-100 text-purple-700">
            <i class="fa-solid fa-users-gear text-lg"></i>
        </div>
        <div>
            <h1 class="text-xl font-bold text-slate-900">
                Affectations des agents
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Gestion des agents de contrôle par événement
            </p>
        </div>
    </div>

    <a
        href="{{ route('affectations-agents.create') }}"
        class="inline-flex items-center gap-2 rounded-xl bg-purple-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-purple-700"
    >
        <i class="fa-solid fa-plus"></i>
        <span class="hidden sm:inline">Nouvelle affectation</span>
        <span class="sm:hidden">Ajouter</span>
    </a>
@endsection

@section('content')
<div class="space-y-6">

    {{-- Indicateurs --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">
                        Affectations affichées
                    </p>
                    <p class="mt-2 text-3xl font-extrabold text-slate-900">
                        {{ $affectations->count() }}
                    </p>
                    <p class="mt-1 text-xs text-slate-500">
                        Sur cette page
                    </p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-purple-50 text-purple-600">
                    <i class="fa-solid fa-clipboard-list text-xl"></i>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">
                        Total des affectations
                    </p>
                    <p class="mt-2 text-3xl font-extrabold text-slate-900">
                        {{ $affectations->total() }}
                    </p>
                    <p class="mt-1 text-xs text-slate-500">
                        Toutes les pages confondues
                    </p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                    <i class="fa-solid fa-user-check text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Erreurs de validation --}}
    @if ($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-rose-800">
            <p class="font-semibold">
                <i class="fa-solid fa-triangle-exclamation mr-2"></i>
                Une opération n’a pas pu être effectuée.
            </p>
            <ul class="mt-2 list-inside list-disc space-y-1 text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Tableau --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-col gap-2 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <div>
                <h2 class="font-bold text-slate-900">
                    Liste des affectations
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Consulte, modifie ou supprime une affectation.
                </p>
            </div>
            <span class="inline-flex w-fit items-center gap-2 rounded-full bg-purple-50 px-3 py-1.5 text-xs font-semibold text-purple-700">
                <i class="fa-solid fa-database"></i>
                {{ $affectations->total() }} résultat(s)
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                            Agent
                        </th>
                        <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                            Événement
                        </th>
                        <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                            Date d’affectation
                        </th>
                        <th class="px-5 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">
                            Actions
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse ($affectations as $affectation)
                        <tr class="transition hover:bg-slate-50/80">
                            <td class="whitespace-nowrap px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-purple-100 font-bold text-purple-700">
                                        {{ strtoupper(substr($affectation->agent->nom ?? 'A', 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-slate-800">
                                            {{ $affectation->agent->nom ?? 'Agent inconnu' }}
                                            {{ $affectation->agent->prenom ?? '' }}
                                        </p>
                                        <p class="mt-1 text-xs text-slate-400">
                                            ID : {{ $affectation->id_utilisateur }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex items-start gap-2">
                                    <i class="fa-solid fa-calendar-day mt-1 text-purple-500"></i>
                                    <div>
                                        <p class="font-medium text-slate-800">
                                            {{ $affectation->evenement->titre ?? 'Événement inconnu' }}
                                        </p>
                                        <p class="mt-1 text-xs text-slate-400">
                                            ID : {{ $affectation->id_evenement }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600">
                                @if ($affectation->date_affectation)
                                    <div class="flex items-center gap-2">
                                        <i class="fa-regular fa-clock text-slate-400"></i>
                                        {{ \Carbon\Carbon::parse($affectation->date_affectation)->format('d/m/Y à H:i') }}
                                    </div>
                                @else
                                    <span class="text-slate-400">Non renseignée</span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a
                                        href="{{ route('affectations-agents.show', [
                                            'evenement' => $affectation->id_evenement,
                                            'agent' => $affectation->id_utilisateur
                                        ]) }}"
                                        title="Voir les détails"
                                        aria-label="Voir les détails"
                                        class="flex h-9 w-9 items-center justify-center rounded-lg border border-purple-100 bg-purple-50 text-purple-700 transition hover:bg-purple-100"
                                    >
                                        <i class="fa-solid fa-eye"></i>
                                    </a>

                                    <a
                                        href="{{ route('affectations-agents.edit', [
                                            'evenement' => $affectation->id_evenement,
                                            'agent' => $affectation->id_utilisateur
                                        ]) }}"
                                        title="Modifier"
                                        aria-label="Modifier"
                                        class="flex h-9 w-9 items-center justify-center rounded-lg border border-amber-100 bg-amber-50 text-amber-700 transition hover:bg-amber-100"
                                    >
                                        <i class="fa-solid fa-pen"></i>
                                    </a>

                                    <form
                                        action="{{ route('affectations-agents.destroy', [
                                            'evenement' => $affectation->id_evenement,
                                            'agent' => $affectation->id_utilisateur
                                        ]) }}"
                                        method="POST"
                                        onsubmit="return confirm('Voulez-vous vraiment supprimer cette affectation ?');"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            title="Supprimer"
                                            aria-label="Supprimer"
                                            class="flex h-9 w-9 items-center justify-center rounded-lg border border-rose-100 bg-rose-50 text-rose-600 transition hover:bg-rose-100"
                                        >
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-16 text-center">
                                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                                    <i class="fa-solid fa-users-slash text-2xl"></i>
                                </div>
                                <h3 class="mt-4 font-bold text-slate-800">
                                    Aucune affectation
                                </h3>
                                <p class="mt-2 text-sm text-slate-500">
                                    Aucune affectation n’est enregistrée pour le moment.
                                </p>
                                <a
                                    href="{{ route('affectations-agents.create') }}"
                                    class="mt-5 inline-flex items-center gap-2 rounded-xl bg-purple-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-purple-700"
                                >
                                    <i class="fa-solid fa-plus"></i>
                                    Créer une affectation
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($affectations->hasPages())
            <div class="border-t border-slate-100 px-5 py-4 sm:px-6">
                {{ $affectations->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
