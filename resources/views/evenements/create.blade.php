
@extends('layouts.app')

@section('title', 'Créer un événement — EventPredict')

@section('header')
    <div>
        <a href="{{ route('evenements.index') }}" class="text-sm font-semibold text-purple-600 hover:text-purple-800">
            <i class="fa-solid fa-arrow-left mr-2"></i>Retour aux événements
        </a>
        <h1 class="mt-3 text-2xl font-extrabold text-slate-900 sm:text-3xl">Créer un événement</h1>
        <p class="mt-2 text-sm text-slate-500">Renseignez les informations pour préparer votre événement.</p>
    </div>
@endsection

@section('content')
<div class="mx-auto max-w-4xl">

    <div class="mb-6 rounded-2xl border border-purple-100 bg-purple-50 p-4">
        <div class="flex gap-3">
            <i class="fa-solid fa-circle-info mt-0.5 text-purple-600"></i>
            <div>
                <p class="text-sm font-bold text-purple-900">Avant de commencer</p>
                <p class="mt-1 text-sm leading-6 text-purple-800">
                    Les champs marqués d'un astérisque (*) sont obligatoires.
                    Le nouvel événement sera enregistré en brouillon.
                </p>
            </div>
        </div>
    </div>

    @if($errors->any())
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
            <p class="font-bold"><i class="fa-solid fa-triangle-exclamation mr-2"></i>Vérifiez les informations saisies.</p>
            <ul class="mt-2 list-inside list-disc space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('evenements.store') }}" method="POST" enctype="multipart/form-data">
        @include('evenements._form')
    </form>
</div>
@endsection
