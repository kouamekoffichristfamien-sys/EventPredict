
@extends('layouts.app')

@section('title', 'Nouvelle catégorie de billet - EventPredict')

@section('header')
    <div>
        <div class="flex items-center gap-2 text-sm text-slate-500">
            <a href="{{ route('categories-billets.index') }}" class="hover:text-purple-600">
                Catégories de billets
            </a>
            <i class="fa-solid fa-chevron-right text-xs"></i>
            <span class="text-slate-700">Création</span>
        </div>

        <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900">
            Nouvelle catégorie
        </h1>

        <p class="mt-1 text-sm text-slate-500">
            Configure les billets proposés pour un événement.
        </p>
    </div>

    <div class="hidden h-12 w-12 items-center justify-center rounded-2xl bg-purple-50 text-purple-600 sm:flex">
        <i class="fa-solid fa-ticket text-xl"></i>
    </div>
@endsection

@section('content')
    <div class="mx-auto max-w-3xl">

        <div class="mb-6 rounded-2xl border border-purple-100 bg-purple-50/70 p-4">
            <div class="flex items-start gap-3">
                <i class="fa-solid fa-circle-info mt-1 text-purple-600"></i>

                <div>
                    <h2 class="text-sm font-bold text-purple-900">Avant de commencer</h2>
                    <p class="mt-1 text-sm leading-6 text-purple-800">
                        Sélectionne l'événement concerné, puis définis le nom,
                        le prix et le nombre de billets disponibles.
                    </p>
                </div>
            </div>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-6 py-5 sm:px-8">
                <h2 class="font-bold text-slate-900">Informations de la catégorie</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Les champs marqués d'un astérisque sont obligatoires.
                </p>
            </div>

            <form action="{{ route('categories-billets.store') }}" method="POST" class="p-6 sm:p-8">
                @include('categories_billets._form')
            </form>
        </div>
    </div>
@endsection
