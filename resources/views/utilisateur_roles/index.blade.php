
@extends('layouts.app')

@section('title', 'Attribution des rôles — EventPredict')

@section('content')

<div class="py-4 sm:py-6">

    {{-- En-tête --}}
    <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-brand-600">
                Administration
            </span>
            <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
                Attribution des rôles
            </h1>
            <p class="mt-2 text-sm text-slate-500">
                Consultez les utilisateurs et gérez leurs niveaux d’accès.
            </p>
        </div>

        <a href="{{ route('utilisateur-roles.create') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700">
            <i class="fa-solid fa-plus"></i>
            Attribuer un rôle
        </a>
    </div>

    {{-- Notifications --}}
    @if(session('success'))
        <div class="mb-5 flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-medium text-emerald-800">
            <i class="fa-solid fa-circle-check text-lg text-emerald-600"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-5 flex items-center gap-3 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
            <i class="fa-solid fa-triangle-exclamation text-lg text-rose-600"></i>
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 p-4 text-rose-800">
            <strong class="text-sm">Une erreur est survenue.</strong>
            <ul class="mt-2 list-inside list-disc text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Tableau --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-5 sm:px-6">
            <div>
                <h2 class="font-bold text-slate-800">
                    Utilisateurs et permissions
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Consultez les rôles attribués à chaque compte.
                </p>
            </div>

            <span class="rounded-full bg-brand-50 px-3 py-1.5 text-xs font-bold text-brand-700">
                {{ $utilisateurs->total() }} utilisateur(s)
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[850px] text-left text-sm">

                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-4 font-bold">Utilisateur</th>
                        <th class="px-6 py-4 font-bold">Adresse e-mail</th>
                        <th class="px-6 py-4 font-bold">Rôles attribués</th>
                        <th class="px-6 py-4 text-right font-bold">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($utilisateurs as $utilisateur)

                        <tr class="transition hover:bg-slate-50">

                            {{-- Utilisateur --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-brand-100 font-bold text-brand-700">
                                        {{ mb_strtoupper(mb_substr($utilisateur->prenom ?: $utilisateur->nom ?: 'U', 0, 1)) }}
                                    </div>

                                    <div>
                                        <p class="font-semibold text-slate-800">
                                            {{ $utilisateur->nom }} {{ $utilisateur->prenom }}
                                        </p>
                                        <p class="mt-0.5 text-xs text-slate-400">
                                            Compte #{{ $utilisateur->id }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            {{-- Email --}}
                            <td class="px-6 py-4 text-slate-600">
                                {{ $utilisateur->email }}
                            </td>

                            {{-- Rôles --}}
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap gap-2">
                                    @forelse($utilisateur->roles as $role)
                                        <span class="rounded-full bg-brand-50 px-3 py-1 text-xs font-semibold text-brand-700">
                                            {{ ucfirst($role->libelle_role) }}
                                        </span>
                                    @empty
                                        <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-medium text-amber-700">
                                            Aucun rôle
                                        </span>
                                    @endforelse
                                </div>
                            </td>

                            {{-- Actions --}}
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap items-center justify-end gap-2">

                                    <a href="{{ route('utilisateur-roles.show', $utilisateur->id) }}"
                                       class="inline-flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 transition hover:border-brand-200 hover:bg-brand-50 hover:text-brand-700">
                                        <i class="fa-solid fa-eye"></i>
                                        Voir
                                    </a>

                                    @if($utilisateur->roles->isNotEmpty())

                                        <form method="POST"
                                              action="{{ route('utilisateur-roles.destroy', $utilisateur->id) }}"
                                              onsubmit="return confirm('Confirmer le retrait du rôle sélectionné ?');"
                                              class="flex items-center gap-2">

                                            @csrf
                                            @method('DELETE')

                                            <label for="role_{{ $utilisateur->id }}" class="sr-only">
                                                Rôle à retirer pour {{ $utilisateur->nom }}
                                            </label>

                                            <select
                                                id="role_{{ $utilisateur->id }}"
                                                name="id_role"
                                                required
                                                class="max-w-[150px] rounded-lg border border-slate-200 bg-white px-2 py-2 text-xs text-slate-700 outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100"
                                            >
                                                @foreach($utilisateur->roles as $role)
                                                    <option value="{{ $role->id_role }}">
                                                        {{ $role->libelle_role }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <button type="submit"
                                                    class="inline-flex items-center gap-2 rounded-lg border border-rose-200 px-3 py-2 text-xs font-semibold text-rose-600 transition hover:bg-rose-50">
                                                <i class="fa-solid fa-user-minus"></i>
                                                Retirer
                                            </button>

                                        </form>

                                    @endif

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center">
                                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 text-xl text-slate-400">
                                    <i class="fa-solid fa-users"></i>
                                </div>
                                <h3 class="mt-4 font-semibold text-slate-800">
                                    Aucun utilisateur trouvé
                                </h3>
                                <p class="mt-1 text-sm text-slate-500">
                                    Les utilisateurs apparaîtront ici lorsqu’ils seront enregistrés.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($utilisateurs->hasPages())
            <div class="border-t border-slate-100 px-5 py-4 sm:px-6">
                {{ $utilisateurs->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
