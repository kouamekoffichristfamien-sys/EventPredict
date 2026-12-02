
@extends('layouts.app')

@section('title', 'Modifier une catégorie - EventPredict')

@section('header')
    <div>
        <div class="flex items-center gap-2 text-sm text-slate-500">
            <a href="{{ route('categories-billets.index') }}" class="hover:text-purple-600">
                Catégories de billets
            </a>
            <i class="fa-solid fa-chevron-right text-xs"></i>
            <span class="text-slate-700">Modification</span>
        </div>

        <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900">
            Modifier la catégorie
        </h1>

        <p class="mt-1 text-sm text-slate-500">
            Mets à jour les informations du billet.
        </p>
    </div>

    <div class="hidden h-12 w-12 items-center justify-center rounded-2xl bg-amber-50 text-amber-600 sm:flex">
        <i class="fa-solid fa-pen-to-square text-xl"></i>
    </div>
@endsection

@section('content')
    <div class="mx-auto max-w-3xl">

        <div class="mb-6 flex items-center gap-4 rounded-2xl border border-amber-200 bg-amber-50 p-4">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-white text-amber-600 shadow-sm">
                <i class="fa-solid fa-ticket text-lg"></i>
            </div>

            <div class="min-w-0">
                <p class="text-xs font-semibold uppercase tracking-wider text-amber-700">
                    Catégorie sélectionnée
                </p>
                <h2 class="mt-1 truncate font-bold text-slate-900">
                    {{ $categorie->nom_categorie }}
                </h2>
                <p class="mt-1 text-sm text-slate-600">
                    Référence : #{{ $categorie->id_categorie }}
                </p>
            </div>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-6 py-5 sm:px-8">
                <h2 class="font-bold text-slate-900">Modifier les informations</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Vérifie les informations avant d'enregistrer.
                </p>
            </div>

            <form
                action="{{ route('categories-billets.update', $categorie->id_categorie) }}"
                method="POST"
                class="p-6 sm:p-8"
            >
                @csrf
                @method('PUT')

                @include('categories_billets._form')
            </form>
        </div>
    </div>
@endsection
