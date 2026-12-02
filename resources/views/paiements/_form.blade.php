
@php
    $lignes = $commande->lignes;
    $montantTotal = $lignes->sum(
        fn ($ligne) => (float) $ligne->quantite * (float) $ligne->prix_unitaire
    );
@endphp

<div class="space-y-6">

    {{-- Informations de la commande --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6">
        <div class="mb-5 flex items-center gap-3">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-purple-50 text-purple-700">
                <i class="fa-solid fa-receipt text-lg"></i>
            </div>
            <div>
                <h2 class="font-bold text-slate-900">Résumé de la commande</h2>
                <p class="text-sm text-slate-500">
                    Commande #{{ $commande->id_commande }}
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div class="rounded-xl bg-slate-50 p-4">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                    Référence
                </p>
                <p class="mt-2 font-bold text-slate-800">
                    CMD-{{ $commande->id_commande }}
                </p>
            </div>

            <div class="rounded-xl bg-slate-50 p-4">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                    Statut
                </p>
                <p class="mt-2 inline-flex items-center gap-2 text-sm font-bold text-amber-700">
                    <span class="h-2 w-2 rounded-full bg-amber-500"></span>
                    En attente de paiement
                </p>
            </div>
        </div>
    </div>

    {{-- Détail des billets --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
        <div class="border-b border-slate-100 px-5 py-4">
            <h2 class="font-bold text-slate-900">Détail des billets</h2>
            <p class="mt-1 text-sm text-slate-500">
                Vérifie les quantités et les montants avant de confirmer.
            </p>
        </div>

        <div class="divide-y divide-slate-100">
            @forelse($lignes as $ligne)
                <div class="flex flex-col justify-between gap-3 px-5 py-4 sm:flex-row sm:items-center">
                    <div class="min-w-0">
                        <p class="font-semibold text-slate-800">
                            {{ $ligne->categorieBillet->nom_categorie
                                ?? $ligne->categorieBillet->libelle
                                ?? 'Billet' }}
                        </p>
                        <p class="mt-1 text-sm text-slate-500">
                            {{ $ligne->quantite }} ×
                            {{ number_format((float) $ligne->prix_unitaire, 0, ',', ' ') }} FCFA
                        </p>
                    </div>

                    <p class="font-bold text-slate-900">
                        {{ number_format(
                            (float) $ligne->quantite * (float) $ligne->prix_unitaire,
                            0,
                            ',',
                            ' '
                        ) }} FCFA
                    </p>
                </div>
            @empty
                <p class="px-5 py-8 text-center text-sm text-slate-500">
                    Aucun billet dans cette commande.
                </p>
            @endforelse
        </div>

        <div class="border-t border-slate-200 bg-slate-50 px-5 py-5">
            <div class="flex items-center justify-between gap-4">
                <span class="font-semibold text-slate-600">Total à régler</span>
                <span class="text-2xl font-extrabold text-purple-800">
                    {{ number_format($montantTotal, 0, ',', ' ') }} FCFA
                </span>
            </div>
        </div>
    </div>

    {{-- Mode de paiement --}}
    <div class="rounded-2xl border border-purple-100 bg-purple-50/70 p-5 sm:p-6">
        <div class="flex items-start gap-4">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-white text-purple-700 shadow-sm">
                <i class="fa-solid fa-flask text-xl"></i>
            </div>

            <div>
                <h2 class="font-bold text-purple-950">Paiement de démonstration</h2>
                <p class="mt-1 text-sm leading-6 text-purple-900/80">
                    Ce mode permet de tester le processus de paiement.
                    En confirmant, le paiement sera marqué comme réussi
                    et les billets seront générés automatiquement.
                </p>

                <span class="mt-3 inline-flex items-center gap-2 rounded-full border border-purple-200 bg-white px-3 py-1.5 text-xs font-bold text-purple-800">
                    <i class="fa-solid fa-circle-info"></i>
                    Aucun débit réel
                </span>
            </div>
        </div>
    </div>

    {{-- Erreurs de validation --}}
    @if($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-rose-800">
            <div class="flex items-center gap-2 font-bold">
                <i class="fa-solid fa-triangle-exclamation"></i>
                Une erreur est survenue
            </div>

            <ul class="mt-2 list-inside list-disc space-y-1 text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Actions --}}
    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
        <a href="{{ route('mes-commandes.index') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-bold text-slate-600 transition hover:bg-slate-50">
            <i class="fa-solid fa-arrow-left"></i>
            Annuler
        </a>

        <button type="submit"
                @disabled($lignes->isEmpty() || $montantTotal <= 0)
                onclick="return confirm('Confirmer le paiement simulé et générer vos billets ?')"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-purple-700 to-fuchsia-700 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-purple-900/20 transition hover:-translate-y-0.5 hover:shadow-xl disabled:cursor-not-allowed disabled:opacity-50">
            <i class="fa-solid fa-lock"></i>
            Confirmer le paiement
        </button>
    </div>

</div>
