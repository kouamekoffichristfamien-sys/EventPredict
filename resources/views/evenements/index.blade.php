
@extends('layouts.app')

@section('title', 'Événements — EventPredict')

@section('header')
    <div>
        <p class="text-sm font-semibold text-purple-600">GESTION ÉVÉNEMENTIELLE</p>
        <h1 class="mt-1 text-2xl font-extrabold text-slate-900 sm:text-3xl">Événements</h1>
        <p class="mt-2 text-sm text-slate-500">Consultez et gérez les événements de la plateforme.</p>
    </div>

    @auth
        @if(auth()->user()->roles()->whereIn('libelle_role', ['administrateur', 'organisateur'])->exists())
            <a href="{{ route('evenements.create') }}"
               class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-purple-600 px-4 py-3 text-sm font-bold text-white shadow-lg shadow-purple-600/20 transition hover:bg-purple-700">
                <i class="fa-solid fa-plus"></i>
                <span class="hidden sm:inline">Créer un événement</span>
                <span class="sm:hidden">Créer</span>
            </a>
        @endif
    @endauth
@endsection

@section('content')
<div class="space-y-6">

    @if(session('success'))
        <div class="flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
            <i class="fa-solid fa-circle-check text-lg"></i>{{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
            <i class="fa-solid fa-circle-exclamation text-lg"></i>{{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Événements sur cette page</p>
            <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $evenements->count() }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Page actuelle</p>
            <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $evenements->currentPage() }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Total des résultats paginés</p>
            <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $evenements->total() }}</p>
        </div>
    </div>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-col gap-4 border-b border-slate-100 p-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-bold text-slate-900">Tous les événements</h2>
                <p class="mt-1 text-sm text-slate-500">Retrouvez les informations et les actions disponibles.</p>
            </div>

            <div class="relative w-full sm:max-w-xs">
                <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <input type="search" id="eventSearch" placeholder="Rechercher un événement..."
                    class="w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-11 pr-4 text-sm outline-none focus:border-purple-500 focus:bg-white focus:ring-4 focus:ring-purple-100">
            </div>
        </div>

        @if($evenements->isEmpty())
            <div class="px-6 py-16 text-center">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-purple-50 text-purple-600">
                    <i class="fa-regular fa-calendar-xmark text-2xl"></i>
                </div>
                <h3 class="mt-4 font-bold text-slate-900">Aucun événement disponible</h3>
                <p class="mt-2 text-sm text-slate-500">Les événements apparaîtront ici dès leur création.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[1000px] text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-5 py-4 font-semibold">Événement</th>
                            <th class="px-5 py-4 font-semibold">Localisation</th>
                            <th class="px-5 py-4 font-semibold">Dates</th>
                            <th class="px-5 py-4 font-semibold">Organisateur</th>
                            <th class="px-5 py-4 font-semibold">Statut</th>
                            <th class="px-5 py-4 font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="eventTableBody" class="divide-y divide-slate-100">
                        @foreach($evenements as $evenement)
                            @php
                                $utilisateur = auth()->user();
                                $estAdmin = $utilisateur && $utilisateur->roles()->where('libelle_role', 'administrateur')->exists();
                                $estOrganisateur = $utilisateur && $utilisateur->roles()->where('libelle_role', 'organisateur')->exists();
                                $estProprietaire = $utilisateur && $evenement->id_organisateur == $utilisateur->id;
                                $peutModifier = $estAdmin || ($estOrganisateur && $estProprietaire);

                                $statutClasses = [
                                    'publie' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
                                    'brouillon' => 'bg-slate-100 text-slate-700 ring-slate-500/20',
                                    'annule' => 'bg-red-50 text-red-700 ring-red-600/20',
                                    'termine' => 'bg-purple-50 text-purple-700 ring-purple-600/20',
                                ];
                            @endphp

                            <tr class="event-row transition hover:bg-slate-50">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-purple-50 text-purple-600">
                                            <i class="fa-solid fa-calendar-day"></i>
                                        </div>
                                        <div class="max-w-xs">
                                            <p class="event-searchable font-bold text-slate-900">{{ $evenement->titre }}</p>
                                            <p class="event-searchable mt-1 text-xs text-slate-500">{{ $evenement->type_evenement }}</p>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-5 py-4">
                                    <p class="event-searchable font-medium text-slate-800">{{ $evenement->ville }}</p>
                                    <p class="event-searchable mt-1 text-xs text-slate-500">{{ $evenement->lieu }}</p>
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap">
                                    <p class="text-slate-700">{{ \Illuminate\Support\Carbon::parse($evenement->date_debut)->format('d/m/Y H:i') }}</p>
                                    <p class="mt-1 text-xs text-slate-500">Fin : {{ \Illuminate\Support\Carbon::parse($evenement->date_fin)->format('d/m/Y H:i') }}</p>
                                </td>

                                <td class="px-5 py-4">
                                    @if($evenement->organisateur)
                                        <p class="event-searchable font-medium text-slate-800">{{ $evenement->organisateur->nom }} {{ $evenement->organisateur->prenom }}</p>
                                        <p class="event-searchable mt-1 text-xs text-slate-500">{{ $evenement->organisateur->email }}</p>
                                    @else
                                        <span class="text-slate-400">Non défini</span>
                                    @endif
                                </td>

                                <td class="px-5 py-4">
                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-bold ring-1 ring-inset {{ $statutClasses[$evenement->statut] ?? 'bg-slate-100 text-slate-700 ring-slate-500/20' }}">
                                        {{ ['publie' => 'Publié', 'brouillon' => 'Brouillon', 'annule' => 'Annulé', 'termine' => 'Terminé'][$evenement->statut] ?? $evenement->statut }}
                                    </span>
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('evenements.show', $evenement) }}" title="Voir"
                                           class="flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 text-slate-600 transition hover:border-purple-200 hover:bg-purple-50 hover:text-purple-700">
                                            <i class="fa-regular fa-eye"></i>
                                        </a>

                                        @if($peutModifier)
                                            <a href="{{ route('evenements.edit', $evenement) }}" title="Modifier"
                                               class="flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 text-purple-600 transition hover:border-purple-200 hover:bg-purple-50">
                                                <i class="fa-solid fa-pen"></i>
                                            </a>

                                            @if($estAdmin || ($estOrganisateur && $estProprietaire && $evenement->statut === 'brouillon'))
                                                <form action="{{ route('evenements.destroy', $evenement) }}" method="POST"
                                                    onsubmit="return confirm('Voulez-vous vraiment supprimer cet événement ?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" title="Supprimer"
                                                        class="flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 text-red-600 transition hover:border-red-200 hover:bg-red-50">
                                                        <i class="fa-regular fa-trash-can"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div id="noSearchResults" class="hidden px-6 py-10 text-center text-sm text-slate-500">
                Aucun événement ne correspond à votre recherche.
            </div>

            <div class="border-t border-slate-100 p-5">
                {{ $evenements->links() }}
            </div>
        @endif
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const search = document.getElementById('eventSearch');
    const rows = document.querySelectorAll('.event-row');
    const emptyMessage = document.getElementById('noSearchResults');

    if (!search) return;

    search.addEventListener('input', function () {
        const query = this.value.trim().toLocaleLowerCase('fr');
        let visible = 0;

        rows.forEach(function (row) {
            const matches = row.textContent.toLocaleLowerCase('fr').includes(query);
            row.classList.toggle('hidden', !matches);
            if (matches) visible++;
        });

        if (emptyMessage) {
            emptyMessage.classList.toggle('hidden', visible !== 0 || query === '');
        }
    });
});
</script>
@endsection
