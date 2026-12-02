
@php
    $categoriesParEvenement = $categories->groupBy('id_evenement');

    // Quantités conservées après une erreur de validation
    $quantites = old('billets', []);

    $totalSelection = 0;
    $nombreBillets = 0;
@endphp

@if($errors->any())
    <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 p-4 text-rose-800">
        <div class="mb-2 flex items-center gap-2 font-bold">
            <i class="fa-solid fa-circle-exclamation"></i>
            Certaines informations doivent être corrigées.
        </div>

        <ul class="list-disc space-y-1 pl-5 text-sm">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="space-y-6">

    <div class="rounded-xl border border-blue-100 bg-blue-50 p-4">
        <div class="flex items-start gap-3">
            <i class="fa-solid fa-circle-info mt-1 text-blue-600"></i>
            <p class="text-sm leading-relaxed text-blue-900">
                Choisissez les quantités souhaitées pour chaque catégorie.
                Vous pouvez sélectionner plusieurs catégories dans plusieurs
                événements. Les catégories laissées à zéro ne seront pas ajoutées.
            </p>
        </div>
    </div>

    @forelse($categoriesParEvenement as $idEvenement => $categoriesEvenement)

        @php
            $evenement = $categoriesEvenement->first()->evenement;

            $nomEvenement = $evenement->titre
                ?? $evenement->nom_evenement
                ?? $evenement->libelle_evenement
                ?? 'Événement #' . $idEvenement;

            $totalEvenement = 0;
        @endphp

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            {{-- En-tête événement --}}
            <div class="border-b border-slate-200 bg-slate-50 px-5 py-4">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-100 text-brand-700">
                        <i class="fa-solid fa-calendar-days text-lg"></i>
                    </div>

                    <div>
                        <h3 class="font-bold text-slate-900">
                            {{ $nomEvenement }}
                        </h3>

                        <p class="text-xs text-slate-500">
                            {{ $categoriesEvenement->count() }}
                            catégorie(s) disponible(s)
                        </p>
                    </div>
                </div>
            </div>

            {{-- Catégories --}}
            <div class="divide-y divide-slate-100">

                @foreach($categoriesEvenement as $categorie)

                    @php
                        $quantite = (int) ($quantites[$categorie->id_categorie] ?? 0);

                        $prix = (float) $categorie->prix;

                        $totalCategorie = $quantite * $prix;

                        $totalEvenement += $totalCategorie;
                    @endphp

                    <div class="p-5">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                            <div class="min-w-0 flex-1">
                                <h4 class="font-semibold text-slate-800">
                                    {{ $categorie->libelle_categorie
                                        ?? $categorie->nom_categorie
                                        ?? 'Catégorie ' . $categorie->id_categorie }}
                                </h4>

                                <p class="mt-1 text-lg font-extrabold text-brand-700">
                                    {{ number_format($prix, 0, ',', ' ') }} FCFA
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    <i class="fa-solid fa-ticket mr-1"></i>
                                    {{ $categorie->quantite_disponible }}
                                    billet(s) disponible(s)
                                </p>
                            </div>

                            <div class="w-full sm:w-36">
                                <label
                                    for="billet_{{ $categorie->id_categorie }}"
                                    class="mb-2 block text-sm font-semibold text-slate-700"
                                >
                                    Quantité
                                </label>

                                <input
                                    id="billet_{{ $categorie->id_categorie }}"
                                    name="billets[{{ $categorie->id_categorie }}]"
                                    type="number"
                                    min="0"
                                    max="{{ min(50, $categorie->quantite_disponible) }}"
                                    step="1"
                                    value="{{ $quantite }}"
                                    data-prix="{{ $prix }}"
                                    class="quantite-billet w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-center text-sm font-semibold text-slate-800 outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-100 @error('billets.' . $categorie->id_categorie) border-rose-500 @enderror"
                                >

                                @error('billets.' . $categorie->id_categorie)
                                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>
                    </div>

                @endforeach

            </div>

        </section>

    @empty

        <div class="rounded-xl border border-amber-200 bg-amber-50 p-5 text-amber-800">
            <i class="fa-solid fa-triangle-exclamation mr-2"></i>
            Aucun billet n'est actuellement disponible.
        </div>

    @endforelse

    {{-- Récapitulatif --}}
    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">

        <h3 class="font-bold text-slate-900">
            <i class="fa-solid fa-receipt mr-2 text-brand-600"></i>
            Récapitulatif de votre sélection
        </h3>

        <div class="mt-4 grid grid-cols-2 gap-4">

            <div class="rounded-xl bg-white p-4">
                <p class="text-xs text-slate-500">Nombre de billets</p>
                <p id="nombre-billets" class="mt-1 text-2xl font-extrabold text-slate-900">
                    0
                </p>
            </div>

            <div class="rounded-xl bg-white p-4">
                <p class="text-xs text-slate-500">Montant sélectionné</p>
                <p id="montant-selection" class="mt-1 text-xl font-extrabold text-brand-700">
                    0 FCFA
                </p>
            </div>

        </div>

        <p class="mt-3 text-xs text-slate-500">
            Le montant définitif sera recalculé et vérifié par le serveur.
        </p>
    </div>

    {{-- Boutons --}}
    <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">

        <a
            href="{{ route('mes-commandes.show', $commande->id_commande) }}"
            class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50"
        >
            <i class="fa-solid fa-arrow-left"></i>
            Voir ma commande
        </a>

        <button
            id="btn-ajouter-billets"
            type="submit"
            @disabled($categories->isEmpty())
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-600 px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-brand-700 disabled:cursor-not-allowed disabled:opacity-50"
        >
            <i class="fa-solid fa-cart-plus"></i>
            Ajouter tous les billets
        </button>

    </div>

</div>

{{-- Calcul dynamique du récapitulatif --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const champs = document.querySelectorAll('.quantite-billet');

    const nombreBillets = document.getElementById('nombre-billets');
    const montantSelection = document.getElementById('montant-selection');

    const bouton = document.getElementById('btn-ajouter-billets');

    function actualiserRecapitulatif() {

        let totalQuantite = 0;
        let totalMontant = 0;

        champs.forEach(function (champ) {

            let quantite = parseInt(champ.value) || 0;

            if (quantite < 0) {
                quantite = 0;
                champ.value = 0;
            }

            const prix = parseFloat(champ.dataset.prix) || 0;

            totalQuantite += quantite;
            totalMontant += quantite * prix;

        });

        nombreBillets.textContent = totalQuantite;

        montantSelection.textContent =
            new Intl.NumberFormat('fr-FR').format(totalMontant) + ' FCFA';

        bouton.disabled = totalQuantite === 0;
    }

    champs.forEach(function (champ) {
        champ.addEventListener('input', actualiserRecapitulatif);
    });

    actualiserRecapitulatif();
});
</script>
