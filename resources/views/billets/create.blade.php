
@extends('layouts.app')

@section('title', 'Création d’un billet - EventPredict')

@section('header')
    <div>
        <div class="flex items-center gap-2 text-sm text-slate-500">
            <a href="{{ route('billets.index') }}" class="hover:text-purple-600">
                Billets
            </a>
            <i class="fa-solid fa-chevron-right text-xs"></i>
            <span class="text-slate-700">Création</span>
        </div>

        <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900">
            Création d’un billet
        </h1>
        <p class="mt-1 text-sm text-slate-500">
            Comprendre comment les billets sont générés.
        </p>
    </div>
@endsection

@section('content')
    <div class="mx-auto max-w-3xl">
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="bg-gradient-to-r from-purple-900 via-purple-800 to-fuchsia-900 px-6 py-8 text-white sm:px-8">
                <div class="flex items-center gap-4">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-white/10 ring-1 ring-white/20">
                        <i class="fa-solid fa-ticket text-2xl"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-extrabold">Génération automatique</h2>
                        <p class="mt-1 text-sm text-purple-100">
                            Des billets liés aux commandes des clients.
                        </p>
                    </div>
                </div>
            </div>

            <div class="space-y-6 p-6 sm:p-8">
                <div class="rounded-xl border border-purple-100 bg-purple-50 p-5">
                    <div class="flex items-start gap-3">
                        <i class="fa-solid fa-circle-info mt-1 text-purple-600"></i>
                        <div>
                            <h3 class="font-bold text-purple-900">
                                Pourquoi la création manuelle est-elle désactivée ?
                            </h3>
                            <p class="mt-2 text-sm leading-6 text-purple-800">
                                Chaque billet doit être associé à une ligne de commande.
                                Il doit également posséder un identifiant QR unique et un statut cohérent.
                                La génération automatique évite de créer des billets sans achat correspondant.
                            </p>
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="font-bold text-slate-900">Processus de génération</h3>

                    <div class="mt-4 space-y-4">
                        <div class="flex items-start gap-4">
                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-purple-50 font-bold text-purple-700">
                                1
                            </div>
                            <div>
                                <p class="font-semibold text-slate-800">Le client passe une commande</p>
                                <p class="mt-1 text-sm leading-6 text-slate-500">
                                    Il choisit une catégorie et la quantité de billets souhaitée.
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-purple-50 font-bold text-purple-700">
                                2
                            </div>
                            <div>
                                <p class="font-semibold text-slate-800">Le paiement est confirmé</p>
                                <p class="mt-1 text-sm leading-6 text-slate-500">
                                    Le système vérifie que la commande remplit les conditions de délivrance.
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-emerald-50 font-bold text-emerald-700">
                                3
                            </div>
                            <div>
                                <p class="font-semibold text-slate-800">Les billets sont générés</p>
                                <p class="mt-1 text-sm leading-6 text-slate-500">
                                    Chaque billet reçoit son propre token QR et peut être contrôlé lors de l’événement.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:justify-end">
                    <a
                        href="{{ route('billets.index') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50"
                    >
                        <i class="fa-solid fa-arrow-left"></i>
                        Retour aux billets
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
