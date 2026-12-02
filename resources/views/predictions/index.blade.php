@extends('layouts.app')

@section('title', 'Prédictions — EventPredict')

@section('content')
<div class="space-y-7">

    {{-- En-tête --}}
    <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
        <div>
            <div class="mb-2 flex items-center gap-2 text-xs font-bold uppercase tracking-widest text-purple-700">
                <i class="fa-solid fa-brain"></i>
                Centre d'analyse IA
            </div>

            <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">
                Prédictions
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                Consulte et gère les estimations générées pour tes événements.
            </p>
        </div>

        <a href="{{ route('predictions.create') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-purple-700 to-fuchsia-700 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-purple-900/20 transition hover:-translate-y-0.5 hover:shadow-xl">
            <i class="fa-solid fa-plus"></i>
            Nouvelle prédiction
        </a>
    </div>

    {{-- Messages --}}
    @if(session('success'))
        <div class="flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-800">
            <i class="fa-solid fa-circle-check mt-0.5 text-lg"></i>
            <p class="text-sm font-medium">{{ session('success') }}</p>
        </div>
    @endif

    @if(session('error'))
        <div class="flex items-start gap-3 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-rose-800">
            <i class="fa-solid fa-circle-exclamation mt-0.5 text-lg"></i>
            <p class="text-sm font-medium">{{ session('error') }}</p>
        </div>
    @endif

    {{-- Indicateurs --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Prédictions enregistrées</p>
                    <p class="mt-2 text-3xl font-extrabold text-slate-900">
                        {{ number_format($items->total(), 0, ',', ' ') }}
                    </p>
                    <p class="mt-1 text-xs text-slate-400">Total dans la base</p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-purple-50 text-purple-700">
                    <i class="fa-solid fa-chart-line text-xl"></i>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Estimations sur cette page</p>
                    <p class="mt-2 text-3xl font-extrabold text-slate-900">
                        {{ number_format($items->sum('nombre_estime'), 0, ',', ' ') }}
                    </p>
                    <p class="mt-1 text-xs text-slate-400">Somme des résultats affichés</p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-700">
                    <i class="fa-solid fa-users text-xl"></i>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:col-span-2 xl:col-span-1">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Page actuelle</p>
                    <p class="mt-2 text-3xl font-extrabold text-slate-900">
                        {{ $items->currentPage() }}
                        <span class="text-lg font-semibold text-slate-400">
                            / {{ max(1, $items->lastPage()) }}
                        </span>
                    </p>
                    <p class="mt-1 text-xs text-slate-400">10 résultats maximum par page</p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-fuchsia-50 text-fuchsia-700">
                    <i class="fa-solid fa-layer-group text-xl"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- Tableau --}}
    <div class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm">

        <div class="flex flex-col justify-between gap-3 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:px-6">
            <div>
                <h2 class="font-bold text-slate-900">Historique des prédictions</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Les plus récentes apparaissent en premier.
                </p>
            </div>

            <span class="inline-flex w-fit items-center gap-2 rounded-full bg-purple-50 px-3 py-1.5 text-xs font-bold text-purple-700">
                <span class="h-2 w-2 rounded-full bg-purple-500"></span>
                {{ $items->total() }} résultat(s)
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-left">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="whitespace-nowrap px-5 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">
                            Événement
                        </th>
                        <th class="whitespace-nowrap px-5 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">
                            Date
                        </th>
                        <th class="whitespace-nowrap px-5 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">
                            Estimation
                        </th>
                        <th class="whitespace-nowrap px-5 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">
                            Modèle
                        </th>
                        <th class="whitespace-nowrap px-5 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">
                            Version
                        </th>
                        <th class="whitespace-nowrap px-5 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">
                            Actions
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse($items as $prediction)
                        <tr class="transition hover:bg-slate-50/80">

                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-purple-50 text-purple-700">
                                        <i class="fa-solid fa-calendar-day"></i>
                                    </div>

                                    <div class="min-w-0">
                                        <p class="max-w-xs truncate font-semibold text-slate-800">
                                            {{ $prediction->evenement->titre ?? 'Événement supprimé' }}
                                        </p>
                                        <p class="mt-1 text-xs text-slate-400">
                                            Réf. #{{ $prediction->id_prediction }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                @if($prediction->date_prediction)
                                    <p class="text-sm font-medium text-slate-700">
                                        {{ $prediction->date_prediction->format('d/m/Y') }}
                                    </p>
                                    <p class="mt-1 text-xs text-slate-400">
                                        {{ $prediction->date_prediction->format('H:i') }}
                                    </p>
                                @else
                                    <span class="text-sm text-slate-400">Non disponible</span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="inline-flex items-center gap-2 rounded-xl bg-emerald-50 px-3 py-2 text-sm font-bold text-emerald-700">
                                    <i class="fa-solid fa-users text-xs"></i>
                                    {{ number_format($prediction->nombre_estime, 0, ',', ' ') }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                <span class="inline-flex max-w-44 items-center gap-2 rounded-lg bg-fuchsia-50 px-3 py-1.5 text-xs font-semibold text-fuchsia-700">
                                    <i class="fa-solid fa-microchip"></i>
                                    <span class="truncate">{{ $prediction->modele_utilise }}</span>
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                @if($prediction->version_modele)
                                    <span class="rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-600">
                                        v{{ $prediction->version_modele }}
                                    </span>
                                @else
                                    <span class="text-sm text-slate-400">—</span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('predictions.show', $prediction->id_prediction) }}"
                                       title="Consulter le détail"
                                       aria-label="Consulter le détail"
                                       class="flex h-9 w-9 items-center justify-center rounded-lg border border-purple-100 bg-purple-50 text-purple-700 transition hover:bg-purple-100">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>

                                    <a href="{{ route('predictions.edit', $prediction->id_prediction) }}"
                                       title="Modifier"
                                       aria-label="Modifier"
                                       class="flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 transition hover:border-fuchsia-200 hover:bg-fuchsia-50 hover:text-fuchsia-700">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>

                                    <form method="POST"
                                          action="{{ route('predictions.destroy', $prediction->id_prediction) }}"
                                          onsubmit="return confirm('Veux-tu vraiment supprimer cette prédiction ?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                title="Supprimer"
                                                aria-label="Supprimer"
                                                class="flex h-9 w-9 items-center justify-center rounded-lg border border-rose-100 bg-rose-50 text-rose-600 transition hover:bg-rose-100">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-16 text-center">
                                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                                    <i class="fa-solid fa-chart-column text-2xl"></i>
                                </div>

                                <h3 class="mt-5 font-bold text-slate-800">
                                    Aucune prédiction enregistrée
                                </h3>

                                <p class="mx-auto mt-2 max-w-sm text-sm text-slate-500">
                                    Commence par enregistrer une prédiction pour consulter son historique ici.
                                </p>

                                <a href="{{ route('predictions.create') }}"
                                   class="mt-5 inline-flex items-center gap-2 rounded-xl bg-purple-700 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-purple-800">
                                    <i class="fa-solid fa-plus"></i>
                                    Créer une prédiction
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($items->hasPages())
            <div class="flex flex-col gap-4 border-t border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-sm text-slate-500">
                    Affichage de
                    <span class="font-semibold text-slate-800">{{ $items->firstItem() }}</span>
                    à
                    <span class="font-semibold text-slate-800">{{ $items->lastItem() }}</span>
                    sur
                    <span class="font-semibold text-slate-800">{{ $items->total() }}</span>
                    résultat(s)
                </p>

                <div class="text-sm">
                    {{ $items->links() }}
                </div>
            </div>
        @endif

    </div>
</div>
@endsection
