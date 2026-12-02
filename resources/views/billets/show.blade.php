@extends('layouts.app')

@section('title', 'Billet #' . $billet->id_billet . ' - EventPredict')

@section('header')
    <div>
        <div class="flex items-center gap-2 text-sm text-slate-500">
            <a href="{{ route('billets.index') }}" class="hover:text-purple-600">
                Billets
            </a>
            <i class="fa-solid fa-chevron-right text-xs"></i>
            <span class="text-slate-700">Billet #{{ $billet->id_billet }}</span>
        </div>

        <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
            Détails du billet
        </h1>
        <p class="mt-1 text-sm text-slate-500">
            Informations du billet et de la commande associée.
        </p>
    </div>

    <a
        href="{{ route('billets.index') }}"
        class="inline-flex shrink-0 items-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50"
    >
        <i class="fa-solid fa-arrow-left"></i>
        <span class="hidden sm:inline">Retour à la liste</span>
        <span class="sm:hidden">Retour</span>
    </a>
@endsection

@section('content')
    @php
        $statut = $billet->statut_billet ?? 'inconnu';

        $couleurs = [
            'valide' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
            'utilise' => 'bg-purple-50 text-purple-700 ring-purple-600/20',
            'annule' => 'bg-rose-50 text-rose-700 ring-rose-600/20',
            'expire' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
        ];

        $couleur = $couleurs[$statut] ?? 'bg-slate-100 text-slate-700 ring-slate-500/20';
    @endphp

    <div class="mx-auto max-w-4xl space-y-6">

        {{-- Résumé du billet --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="bg-gradient-to-r from-purple-900 via-purple-800 to-fuchsia-900 px-6 py-8 text-white sm:px-8">
                <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-4">
                        <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-white/10 ring-1 ring-white/20">
                            <i class="fa-solid fa-ticket text-3xl"></i>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-purple-200">Référence du billet</p>
                            <h2 class="mt-1 text-2xl font-extrabold">
                                #{{ $billet->id_billet }}
                            </h2>
                            <p class="mt-1 text-sm text-purple-100">
                                Détails et état du billet
                            </p>
                        </div>
                    </div>

                    <span class="inline-flex w-fit items-center gap-2 rounded-full bg-white px-4 py-2 text-sm font-bold ring-1 ring-inset {{ $couleur }}">
                        <span class="h-2 w-2 rounded-full bg-current"></span>
                        {{ ucfirst($statut) }}
                    </span>
                </div>
            </div>

            <div class="p-6 sm:p-8">
                <h3 class="font-bold text-slate-900">Référence du billet</h3>
                <p class="mt-1 text-sm text-slate-500">
                    Identifiant permettant de retrouver ce billet.
                </p>

                <div class="mt-5 rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-sm font-semibold text-slate-500">
                        Référence du billet
                    </p>

                    <p class="mt-2 break-all font-mono text-sm font-bold text-slate-800">
                        {{ $billet->code_unique }}
                    </p>

                    <p class="mt-2 text-xs text-slate-500">
                        Le QR Code est généré dans le billet PDF.
                    </p>
                </div>

                <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="rounded-xl border border-slate-100 p-4">
                        <p class="text-sm text-slate-500">Identifiant interne</p>
                        <p class="mt-2 font-bold text-slate-900">
                            #{{ $billet->id_billet }}
                        </p>
                    </div>

                    <div class="rounded-xl border border-slate-100 p-4">
                        <p class="text-sm text-slate-500">Date d’utilisation</p>
                        <p class="mt-2 font-bold text-slate-900">
                            {{ $billet->date_utilisation
                                ? \Carbon\Carbon::parse($billet->date_utilisation)->format('d/m/Y à H:i')
                                : 'Pas encore utilisé' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Commande associée --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-6 py-5 sm:px-8">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-50 text-violet-600">
                        <i class="fa-solid fa-receipt"></i>
                    </div>
                    <div>
                        <h2 class="font-bold text-slate-900">Commande associée</h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Origine et catégorie du billet.
                        </p>
                    </div>
                </div>
            </div>

            <div class="p-6 sm:p-8">
                @if ($billet->ligneCommande)
                    <dl class="divide-y divide-slate-100">

                        <div class="grid grid-cols-1 gap-2 py-4 sm:grid-cols-3 sm:gap-4">
                            <dt class="text-sm font-semibold text-slate-500">Ligne de commande</dt>
                            <dd class="text-sm font-bold text-slate-900 sm:col-span-2">
                                #{{ $billet->ligneCommande->id_ligne ?? '—' }}
                            </dd>
                        </div>

                        <div class="grid grid-cols-1 gap-2 py-4 sm:grid-cols-3 sm:gap-4">
                            <dt class="text-sm font-semibold text-slate-500">Commande</dt>
                            <dd class="text-sm font-bold text-slate-900 sm:col-span-2">
                                @if ($billet->ligneCommande->commande)
                                    #{{ $billet->ligneCommande->commande->id_commande }}
                                @else
                                    Non associée
                                @endif
                            </dd>
                        </div>

                        <div class="grid grid-cols-1 gap-2 py-4 sm:grid-cols-3 sm:gap-4">
    <dt class="text-sm font-semibold text-slate-500">Événement</dt>
    <dd class="text-sm font-bold text-slate-900 sm:col-span-2">
        {{ $billet->ligneCommande->categorieBillet?->evenement?->titre ?? 'Non renseigné' }}
    </dd>
</div>

                        <div class="grid grid-cols-1 gap-2 py-4 sm:grid-cols-3 sm:gap-4">
                            <dt class="text-sm font-semibold text-slate-500">Catégorie</dt>
                            <dd class="text-sm font-bold text-slate-900 sm:col-span-2">
                                {{ $billet->ligneCommande->categorieBillet?->nom_categorie ?? 'Non renseignée' }}
                            </dd>
                        </div>

                        <div class="grid grid-cols-1 gap-2 py-4 sm:grid-cols-3 sm:gap-4">
                            <dt class="text-sm font-semibold text-slate-500">Quantité de la ligne</dt>
                            <dd class="text-sm font-bold text-slate-900 sm:col-span-2">
                                {{ $billet->ligneCommande->quantite ?? '—' }}
                            </dd>
                        </div>
                    </dl>
                @else
                    <div class="rounded-xl border border-amber-200 bg-amber-50 p-4">
                        <div class="flex items-start gap-3">
                            <i class="fa-solid fa-triangle-exclamation mt-0.5 text-amber-600"></i>
                            <div>
                                <p class="font-semibold text-amber-900">
                                    Aucune ligne de commande associée
                                </p>
                                <p class="mt-1 text-sm leading-6 text-amber-800">
                                    Ce billet n'est relié à aucune ligne de commande. Vérifie ses données avant de l'utiliser.
                                </p>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">

            <a
                href="{{ route('billets.index') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50"
            >
                <i class="fa-solid fa-arrow-left"></i>
                Retour à la liste
            </a>

            @if ($isAdmin)
                <a
                    href="{{ route('billets.edit', $billet->id_billet) }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl border border-amber-200 bg-amber-50 px-5 py-3 text-sm font-semibold text-amber-700 transition hover:bg-amber-100"
                >
                    <i class="fa-solid fa-pen-to-square"></i>
                    Modifier le statut
                </a>
            @endif

            @if ($billet->ligneCommande?->commande?->statut_commande === 'payee')
                <a
                    href="{{ route('billets.pdf', $billet->id_billet) }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-purple-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-purple-700 focus:outline-none focus:ring-4 focus:ring-purple-200"
                >
                    <i class="fa-solid fa-file-pdf"></i>
                    Télécharger le billet PDF
                </a>
            @endif

        </div>
    </div>
@endsection
