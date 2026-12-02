@extends('layouts.app')

@section('title', 'Nouvelle commande - EventPredict')

@section('header')
    <div>
        <p class="text-sm font-semibold text-brand-600 mb-1">ESPACE CLIENT</p>
        <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900">
            Nouvelle commande
        </h1>
        <p class="mt-1 text-sm text-slate-500">
            Créez une commande puis sélectionnez les billets de plusieurs événements.
        </p>
    </div>
@endsection

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <div class="bg-gradient-to-r from-brand-900 via-brand-800 to-fuchsia-900
                rounded-3xl p-6 md:p-8 text-white shadow-lg">

        <div class="flex items-start gap-4">
            <div class="w-14 h-14 shrink-0 rounded-2xl bg-white/10
                        flex items-center justify-center">
                <i class="fa-solid fa-ticket text-2xl"></i>
            </div>

            <div>
                <h2 class="text-xl font-bold">
                    Composez votre commande
                </h2>
                <p class="text-purple-100 mt-2 leading-relaxed">
                    Regroupez dans une seule commande les billets de plusieurs
                    événements et de différentes catégories.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mt-7">
            <div class="rounded-xl bg-white/10 p-3">
                <span class="text-purple-200 text-xs font-semibold">ÉTAPE 1</span>
                <p class="mt-1 font-semibold text-sm">Créer la commande</p>
            </div>

            <div class="rounded-xl bg-white/10 p-3">
                <span class="text-purple-200 text-xs font-semibold">ÉTAPE 2</span>
                <p class="mt-1 font-semibold text-sm">Choisir les billets</p>
            </div>

            <div class="rounded-xl bg-white/10 p-3">
                <span class="text-purple-200 text-xs font-semibold">ÉTAPE 3</span>
                <p class="mt-1 font-semibold text-sm">Payer et recevoir les billets</p>
            </div>
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">

        <div class="px-6 py-5 border-b border-slate-100">
            <h2 class="text-lg font-bold text-slate-900">
                <i class="fa-solid fa-file-circle-plus text-brand-600 mr-2"></i>
                Création de votre commande
            </h2>

            <p class="text-sm text-slate-500 mt-1">
                Vous pourrez choisir plusieurs événements après cette étape.
            </p>
        </div>

        <form action="{{ route('mes-commandes.store') }}"
              method="POST"
              class="p-6 space-y-6">

            @csrf

            @if($errors->any())
                <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-rose-800">
                    <div class="flex items-center gap-2 font-semibold mb-2">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        Vérifiez les informations saisies
                    </div>

                    <ul class="list-disc pl-5 space-y-1 text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="rounded-xl bg-blue-50 border border-blue-100 p-5">
                <div class="flex items-start gap-3">
                    <i class="fa-solid fa-circle-info text-blue-600 mt-1"></i>

                    <div>
                        <p class="font-bold text-blue-900">
                            Comment fonctionne votre commande ?
                        </p>

                        <p class="text-sm text-blue-800 mt-2 leading-relaxed">
                            Après la création, vous pourrez sélectionner plusieurs
                            événements, plusieurs catégories de billets et les
                            quantités souhaitées.
                        </p>

                        <p class="text-sm text-blue-800 mt-2 leading-relaxed">
                            Vous pourrez ensuite vérifier le montant total et
                            effectuer un paiement unique pour l'ensemble de votre
                            commande.
                        </p>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-amber-200 bg-amber-50 p-4">
                <div class="flex items-start gap-3 text-amber-900">
                    <i class="fa-solid fa-clock mt-1"></i>

                    <p class="text-sm leading-relaxed">
                        Le délai de réservation de 15 minutes commence lorsque
                        vous ajoutez votre premier billet. Si le paiement n'est
                        pas effectué dans ce délai, la réservation expire et
                        les quantités sont libérées.
                    </p>
                </div>
            </div>

            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-2">

                <a href="{{ route('mes-commandes.index') }}"
                   class="inline-flex justify-center items-center gap-2 px-5 py-3
                          rounded-xl border border-slate-300 text-slate-700
                          font-semibold text-sm hover:bg-slate-50 transition">

                    <i class="fa-solid fa-arrow-left"></i>
                    Annuler
                </a>

                <button type="submit"
                        class="inline-flex justify-center items-center gap-2 px-5 py-3
                               rounded-xl bg-brand-600 text-white font-semibold
                               text-sm hover:bg-brand-700 shadow-sm transition
                               focus:ring-4 focus:ring-brand-100">

                    <i class="fa-solid fa-plus"></i>
                    Créer et choisir les billets
                </button>

            </div>
        </form>
    </div>
</div>
@endsection

