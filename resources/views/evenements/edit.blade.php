
@extends('layouts.app')

@section('title', 'Modifier un événement — EventPredict')

@section('header')
    <div>
        <a href="{{ route('evenements.index') }}" class="text-sm font-semibold text-purple-600 hover:text-purple-800">
            <i class="fa-solid fa-arrow-left mr-2"></i>Retour aux événements
        </a>
        <h1 class="mt-3 text-2xl font-extrabold text-slate-900 sm:text-3xl">Modifier l'événement</h1>
        <p class="mt-2 text-sm text-slate-500">Mettez à jour les informations de votre événement.</p>
    </div>
@endsection

@section('content')
<div class="mx-auto max-w-4xl">

    <div class="mb-6 flex items-center gap-4 rounded-2xl border border-amber-200 bg-amber-50 p-5">
        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
            <i class="fa-solid fa-pen-to-square text-xl"></i>
        </div>
        <div class="min-w-0">
            <p class="text-xs font-bold uppercase tracking-wider text-amber-700">Événement en cours de modification</p>
            <p class="mt-1 break-words font-bold text-slate-900">{{ $evenement->titre }}</p>
        </div>
    </div>

    @if($errors->any())
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
            <p class="font-bold">Veuillez corriger les erreurs suivantes :</p>
            <ul class="mt-2 list-inside list-disc space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('evenements.update', $evenement) }}" method="POST" enctype="multipart/form-data">
        @include('evenements._form')
    </form>
</div>
@endsection
