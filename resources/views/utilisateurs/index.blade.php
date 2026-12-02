
@extends('layouts.app')

@section('title', 'Gestion des utilisateurs — EventPredict')

@section('content')
<div class="space-y-7">

    {{-- En-tête --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="mb-2 flex items-center gap-2 text-xs font-bold uppercase tracking-widest text-purple-700">
                <i class="fa-solid fa-users"></i>
                Administration
            </div>
            <h1 class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                Gestion des utilisateurs
            </h1>
            <p class="mt-2 text-sm text-slate-500">
                Consultez et gérez les comptes de la plateforme EventPredict.
            </p>
        </div>

        <a
            href="{{ route('utilisateurs.create') }}"
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-purple-700 to-fuchsia-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-purple-200 transition hover:-translate-y-0.5"
        >
            <i class="fa-solid fa-user-plus"></i>
            Ajouter un utilisateur
        </a>
    </div>

    {{-- Notifications --}}
    @if(session('success'))
        <div class="flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
            <i class="fa-solid fa-circle-check mt-0.5 text-lg text-emerald-600"></i>
            <p>{{ session('success') }}</p>
        </div>
    @endif

    @if(session('error'))
        <div class="flex items-start gap-3 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
            <i class="fa-solid fa-triangle-exclamation mt-0.5 text-lg text-rose-600"></i>
            <p>{{ session('error') }}</p>
        </div>
    @endif

    {{-- Indicateurs --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-500">Utilisateurs enregistrés</p>
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-purple-50 text-purple-700">
                    <i class="fa-solid fa-users"></i>
                </span>
            </div>
            <p class="mt-4 text-3xl font-extrabold text-slate-900">
                {{ $items->total() }}
            </p>
            <p class="mt-1 text-xs text-slate-500">Comptes dans la plateforme</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-500">Comptes actifs</p>
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                    <i class="fa-solid fa-user-check"></i>
                </span>
            </div>
            <p class="mt-4 text-3xl font-extrabold text-slate-900">
                {{ \App\Models\User::where('statut_compte', 'actif')->count() }}
            </p>
            <p class="mt-1 text-xs text-slate-500">Statut actif</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-500">Comptes suspendus</p>
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-rose-50 text-rose-700">
                    <i class="fa-solid fa-user-lock"></i>
                </span>
            </div>
            <p class="mt-4 text-3xl font-extrabold text-slate-900">
                {{ \App\Models\User::where('statut_compte', 'suspendu')->count() }}
            </p>
            <p class="mt-1 text-xs text-slate-500">Statut suspendu</p>
        </div>
    </div>

    {{-- Tableau --}}
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-col gap-3 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <div>
                <h2 class="font-bold text-slate-800">Tous les utilisateurs</h2>
                <p class="mt-1 text-xs text-slate-500">
                    {{ $items->firstItem() ?? 0 }} à {{ $items->lastItem() ?? 0 }}
                    sur {{ $items->total() }} résultat(s)
                </p>
            </div>
            <span class="inline-flex w-fit items-center gap-2 rounded-full bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-600">
                <i class="fa-solid fa-database"></i>
                Données des comptes
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Utilisateur</th>
                        <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Contact</th>
                        <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Statut</th>
                        <th class="px-5 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse($items as $item)
                        <tr class="transition hover:bg-purple-50/40">
                            <td class="whitespace-nowrap px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-purple-100 to-fuchsia-100 font-extrabold text-purple-800">
                                        {{ mb_strtoupper(mb_substr($item->prenom ?? $item->nom ?? '?', 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-slate-800">
                                            {{ $item->prenom ?? '' }} {{ $item->nom ?? '' }}
                                        </p>
                                        <p class="mt-1 text-xs text-slate-500">
                                            ID #{{ $item->id }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-5 py-4">
                                <p class="text-sm text-slate-700">{{ $item->email ?? '—' }}</p>
                                <p class="mt-1 text-xs text-slate-500">{{ $item->telephone ?? 'Aucun téléphone' }}</p>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                @php
                                    $stylesStatut = [
                                        'actif' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
                                        'inactif' => 'bg-slate-100 text-slate-600 ring-slate-500/20',
                                        'suspendu' => 'bg-rose-50 text-rose-700 ring-rose-600/20',
                                    ];
                                    $styleStatut = $stylesStatut[$item->statut_compte] ?? 'bg-slate-100 text-slate-600 ring-slate-500/20';
                                @endphp

                                <span class="inline-flex items-center gap-2 rounded-full px-3 py-1.5 text-xs font-bold ring-1 ring-inset {{ $styleStatut }}">
                                    <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                                    {{ ucfirst($item->statut_compte ?? 'inconnu') }}
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a
                                        href="{{ route('utilisateurs.show', $item->id) }}"
                                        title="Voir les détails"
                                        aria-label="Voir les détails de {{ $item->prenom }} {{ $item->nom }}"
                                        class="flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 text-slate-600 transition hover:border-purple-200 hover:bg-purple-50 hover:text-purple-700"
                                    >
                                        <i class="fa-solid fa-eye"></i>
                                    </a>

                                    <a
                                        href="{{ route('utilisateurs.edit', $item->id) }}"
                                        title="Modifier"
                                        aria-label="Modifier {{ $item->prenom }} {{ $item->nom }}"
                                        class="flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 text-slate-600 transition hover:border-amber-200 hover:bg-amber-50 hover:text-amber-700"
                                    >
                                        <i class="fa-solid fa-pen"></i>
                                    </a>

                                    <form
                                        method="POST"
                                        action="{{ route('utilisateurs.destroy', $item->id) }}"
                                        onsubmit="return confirm('Confirmer la suppression de cet utilisateur ?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            title="Supprimer"
                                            aria-label="Supprimer {{ $item->prenom }} {{ $item->nom }}"
                                            class="flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 text-slate-600 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-700"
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
                                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                                    <i class="fa-solid fa-users text-2xl"></i>
                                </div>
                                <h3 class="mt-4 font-bold text-slate-800">Aucun utilisateur</h3>
                                <p class="mt-2 text-sm text-slate-500">
                                    Aucun compte ne correspond aux données disponibles.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($items->hasPages())
            <div class="border-t border-slate-100 px-5 py-4 sm:px-6">
                {{ $items->links() }}
            </div>
        @endif
    </section>

</div>
@endsection
