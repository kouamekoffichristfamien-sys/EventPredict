
@extends('layouts.app')

@section('title', 'Gestion des rôles — EventPredict')

@section('content')

<div class="space-y-7">

    {{-- En-tête --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

        <div>
            <span class="mb-3 inline-flex items-center gap-2 rounded-full bg-purple-100 px-3 py-1 text-xs font-bold tracking-wide text-purple-700">
                <i class="fa-solid fa-shield-halved"></i>
                ADMINISTRATION
            </span>

            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
                Gestion des rôles
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                Consultez et gérez les rôles disponibles sur EventPredict.
            </p>
        </div>

        <a href="{{ route('roles.create') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl bg-purple-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-purple-700 hover:shadow-md">
            <i class="fa-solid fa-plus"></i>
            Ajouter un rôle
        </a>
    </div>

    {{-- Messages --}}
    @if (session('success'))
        <div class="flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-800" role="alert">
            <i class="fa-solid fa-circle-check text-xl text-emerald-600"></i>
            <p class="text-sm font-medium">{{ session('success') }}</p>
        </div>
    @endif

    @if (session('error'))
        <div class="flex items-center gap-3 rounded-xl border border-rose-200 bg-rose-50 p-4 text-rose-800" role="alert">
            <i class="fa-solid fa-triangle-exclamation text-xl text-rose-600"></i>
            <p class="text-sm font-medium">{{ session('error') }}</p>
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-rose-800" role="alert">
            <ul class="list-inside list-disc space-y-1 text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Indicateur --}}
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-purple-100 text-xl text-purple-700">
                    <i class="fa-solid fa-user-shield"></i>
                </div>

                <div>
                    <p class="text-sm font-medium text-slate-500">Nombre total de rôles</p>
                    <p class="mt-1 text-3xl font-extrabold text-slate-900">
                        {{ $items->total() }}
                    </p>
                </div>
            </div>
        </div>

    </div>

    {{-- Tableau --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-100 px-5 py-5 sm:px-6">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-purple-50 text-purple-600">
                    <i class="fa-solid fa-list"></i>
                </div>

                <div>
                    <h2 class="font-bold text-slate-900">Liste des rôles</h2>
                    <p class="mt-1 text-xs text-slate-500">
                        Consultez les informations et les actions disponibles.
                    </p>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full min-w-[700px] text-left text-sm">

                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-4 font-bold">ID</th>
                        <th class="px-6 py-4 font-bold">Libellé</th>
                        <th class="px-6 py-4 font-bold">Description</th>
                        <th class="px-6 py-4 text-right font-bold">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse ($items as $item)

                        <tr class="transition hover:bg-slate-50/80">

                            <td class="whitespace-nowrap px-6 py-4">
                                <span class="font-medium text-slate-400">
                                    #{{ $item->id_role }}
                                </span>
                            </td>

                            <td class="px-6 py-4">
                                <span class="inline-flex items-center rounded-full bg-purple-50 px-3 py-1.5 text-xs font-bold text-purple-700">
                                    {{ $item->libelle_role }}
                                </span>
                            </td>

                            <td class="max-w-md px-6 py-4 text-slate-500">
                                {{ $item->description ?: 'Aucune description' }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">

                                    <a href="{{ route('roles.show', $item->id_role) }}"
                                       title="Consulter"
                                       class="flex h-9 w-9 items-center justify-center rounded-lg border border-purple-200 bg-purple-50 text-purple-700 transition hover:bg-purple-100">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>

                                    <a href="{{ route('roles.edit', $item->id_role) }}"
                                       title="Modifier"
                                       class="flex h-9 w-9 items-center justify-center rounded-lg border border-amber-200 bg-amber-50 text-amber-700 transition hover:bg-amber-100">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>

                                    <form method="POST"
                                          action="{{ route('roles.destroy', $item->id_role) }}"
                                          onsubmit="return confirm('Voulez-vous vraiment supprimer ce rôle : {{ addslashes($item->libelle_role) }} ?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                title="Supprimer"
                                                class="flex h-9 w-9 items-center justify-center rounded-lg border border-rose-200 bg-rose-50 text-rose-700 transition hover:bg-rose-100">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="px-6 py-16 text-center">

                                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-2xl text-slate-400">
                                    <i class="fa-solid fa-folder-open"></i>
                                </div>

                                <h3 class="mt-4 font-bold text-slate-800">
                                    Aucun rôle enregistré
                                </h3>

                                <p class="mt-2 text-sm text-slate-500">
                                    Commencez par créer votre premier rôle.
                                </p>

                                <a href="{{ route('roles.create') }}"
                                   class="mt-5 inline-flex items-center gap-2 rounded-xl bg-purple-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-purple-700">
                                    <i class="fa-solid fa-plus"></i>
                                    Créer un rôle
                                </a>

                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($items->hasPages())
            <div class="border-t border-slate-100 px-5 py-4 sm:px-6">
                {{ $items->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
