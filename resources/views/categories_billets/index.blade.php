
@extends('layouts.app')

@section('title', 'Gestion des catégories de billets - EventPredict')

@section('header')
    <div>
        <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
            Catégories de billets
        </h1>
        <p class="mt-1 text-sm text-slate-500">
            Gère les tarifs et les quantités de billets de tes événements.
        </p>
    </div>

    <a
        href="{{ route('categories-billets.create') }}"
        class="inline-flex shrink-0 items-center gap-2 rounded-xl bg-purple-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-purple-700 focus:outline-none focus:ring-4 focus:ring-purple-200"
    >
        <i class="fa-solid fa-plus"></i>
        <span class="hidden sm:inline">Nouvelle catégorie</span>
        <span class="sm:hidden">Ajouter</span>
    </a>
@endsection

@section('content')
    <div class="space-y-6">

        {{-- Indicateurs --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Catégories affichées</p>
                        <p class="mt-2 text-2xl font-extrabold text-slate-900">
                            {{ $categories->count() }}
                        </p>
                        <p class="mt-1 text-xs text-slate-400">Sur cette page</p>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-purple-50 text-purple-600">
                        <i class="fa-solid fa-ticket text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Prix minimum</p>
                        <p class="mt-2 text-2xl font-extrabold text-slate-900">
                            @if ($categories->isNotEmpty())
                                {{ number_format((float) $categories->min('prix'), 0, ',', ' ') }}
                                <span class="text-sm font-semibold text-slate-500">FCFA</span>
                            @else
                                —
                            @endif
                        </p>
                        <p class="mt-1 text-xs text-slate-400">Sur cette page</p>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                        <i class="fa-solid fa-money-bill-wave text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Billets prévus</p>
                        <p class="mt-2 text-2xl font-extrabold text-slate-900">
                            {{ number_format((int) $categories->sum('quantite_totale'), 0, ',', ' ') }}
                        </p>
                        <p class="mt-1 text-xs text-slate-400">Sur cette page</p>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-violet-50 text-violet-600">
                        <i class="fa-solid fa-chart-column text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tableau --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-col gap-2 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <div>
                    <h2 class="font-bold text-slate-900">Liste des catégories</h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Consulte les détails ou modifie une catégorie.
                    </p>
                </div>

                <span class="inline-flex w-fit items-center rounded-full bg-purple-50 px-3 py-1 text-xs font-semibold text-purple-700">
                    {{ $categories->total() }} résultat(s)
                </span>
            </div>

            @if ($categories->isEmpty())
                <div class="px-6 py-16 text-center">
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                        <i class="fa-solid fa-ticket text-2xl"></i>
                    </div>

                    <h3 class="mt-5 text-lg font-bold text-slate-900">
                        Aucune catégorie trouvée
                    </h3>

                    <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500">
                        Aucune catégorie n'est disponible pour le moment. Tu peux en créer une pour un événement autorisé.
                    </p>

                    <a
                        href="{{ route('categories-billets.create') }}"
                        class="mt-6 inline-flex items-center gap-2 rounded-xl bg-purple-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-purple-700"
                    >
                        <i class="fa-solid fa-plus"></i>
                        Créer une catégorie
                    </a>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[850px] text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-5 py-4 font-semibold">Catégorie</th>
                                <th class="px-5 py-4 font-semibold">Événement</th>
                                <th class="px-5 py-4 font-semibold">Prix unitaire</th>
                                <th class="px-5 py-4 font-semibold">Quantité</th>
                                <th class="px-5 py-4 font-semibold">Création</th>
                                <th class="px-5 py-4 text-right font-semibold">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @foreach ($categories as $categorie)
                                <tr class="transition hover:bg-slate-50/80">
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-purple-50 text-purple-600">
                                                <i class="fa-solid fa-ticket"></i>
                                            </div>

                                            <div>
                                                <p class="font-bold text-slate-900">
                                                    {{ $categorie->nom_categorie }}
                                                </p>
                                                <p class="mt-1 text-xs text-slate-400">
                                                    Réf. #{{ $categorie->id_categorie }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-5 py-4">
                                        <span class="font-medium text-slate-700">
                                            {{ $categorie->evenement?->titre ?? 'Événement indisponible' }}
                                        </span>
                                    </td>

                                    <td class="px-5 py-4">
                                        <span class="font-bold text-slate-900">
                                            {{ number_format((float) $categorie->prix, 0, ',', ' ') }}
                                        </span>
                                        <span class="text-xs text-slate-500">FCFA</span>
                                    </td>

                                    <td class="px-5 py-4">
                                        <span class="inline-flex items-center rounded-lg bg-slate-100 px-2.5 py-1.5 font-semibold text-slate-700">
                                            {{ number_format((int) $categorie->quantite_totale, 0, ',', ' ') }}
                                        </span>
                                    </td>

                                    <td class="px-5 py-4 text-slate-500">
                                        {{ $categorie->date_creation
                                            ? \Carbon\Carbon::parse($categorie->date_creation)->format('d/m/Y')
                                            : '—' }}
                                    </td>

                                    <td class="px-5 py-4">
                                        <div class="flex items-center justify-end gap-2">
                                            <a
                                                href="{{ route('categories-billets.show', $categorie->id_categorie) }}"
                                                title="Voir les détails"
                                                aria-label="Voir les détails"
                                                class="flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 text-slate-600 transition hover:border-purple-200 hover:bg-purple-50 hover:text-purple-700"
                                            >
                                                <i class="fa-solid fa-eye"></i>
                                            </a>

                                            <a
                                                href="{{ route('categories-billets.edit', $categorie->id_categorie) }}"
                                                title="Modifier"
                                                aria-label="Modifier"
                                                class="flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 text-slate-600 transition hover:border-amber-200 hover:bg-amber-50 hover:text-amber-700"
                                            >
                                                <i class="fa-solid fa-pen"></i>
                                            </a>

                                            <form
                                                action="{{ route('categories-billets.destroy', $categorie->id_categorie) }}"
                                                method="POST"
                                                onsubmit="return confirm('Supprimer la catégorie {{ addslashes($categorie->nom_categorie) }} ? Cette action est irréversible.');"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    title="Supprimer"
                                                    aria-label="Supprimer"
                                                    class="flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 text-slate-600 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-700"
                                                >
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-slate-100 px-5 py-4 sm:px-6">
                    {{ $categories->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
