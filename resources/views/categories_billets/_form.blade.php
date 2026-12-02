
@csrf

<div class="space-y-6">

    {{-- Événement --}}
    <div>
        <label for="id_evenement" class="block text-sm font-semibold text-slate-700 mb-2">
            Événement associé <span class="text-rose-500">*</span>
        </label>

        <select
            name="id_evenement"
            id="id_evenement"
            required
            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 shadow-sm outline-none transition focus:border-purple-500 focus:ring-4 focus:ring-purple-100 @error('id_evenement') border-rose-500 @enderror"
        >
            <option value="">Sélectionner un événement</option>

            @foreach ($evenements as $evenement)
                <option
                    value="{{ $evenement->id_evenement }}"
                    @selected((string) old('id_evenement', $categorie->id_evenement ?? '') === (string) $evenement->id_evenement)
                >
                    {{ $evenement->titre }} — {{ ucfirst($evenement->statut) }}
                </option>
            @endforeach
        </select>

        @error('id_evenement')
            <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
        @enderror

        @if ($evenements->isEmpty())
            <p class="mt-2 text-sm text-amber-700">
                Aucun événement disponible. Crée d'abord un événement ou vérifie tes autorisations.
            </p>
        @endif
    </div>

    {{-- Nom --}}
    <div>
        <label for="nom_categorie" class="block text-sm font-semibold text-slate-700 mb-2">
            Nom de la catégorie <span class="text-rose-500">*</span>
        </label>

        <input
            type="text"
            name="nom_categorie"
            id="nom_categorie"
            value="{{ old('nom_categorie', $categorie->nom_categorie ?? '') }}"
            maxlength="100"
            required
            placeholder="Ex. : VIP, Standard, Premium..."
            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm shadow-sm outline-none transition placeholder:text-slate-400 focus:border-purple-500 focus:ring-4 focus:ring-purple-100 @error('nom_categorie') border-rose-500 @enderror"
        >

        @error('nom_categorie')
            <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Description --}}
    <div>
        <label for="description" class="block text-sm font-semibold text-slate-700 mb-2">
            Description <span class="font-normal text-slate-400">(facultatif)</span>
        </label>

        <textarea
            name="description"
            id="description"
            rows="4"
            maxlength="255"
            placeholder="Décris les avantages ou les caractéristiques de cette catégorie..."
            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm shadow-sm outline-none transition placeholder:text-slate-400 focus:border-purple-500 focus:ring-4 focus:ring-purple-100 @error('description') border-rose-500 @enderror"
        >{{ old('description', $categorie->description ?? '') }}</textarea>

        @error('description')
            <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
        @enderror

        <p class="mt-1 text-xs text-slate-400">255 caractères maximum.</p>
    </div>

    {{-- Prix et quantité --}}
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

        <div>
            <label for="prix" class="block text-sm font-semibold text-slate-700 mb-2">
                Prix du billet (FCFA) <span class="text-rose-500">*</span>
            </label>

            <div class="relative">
                <input
                    type="number"
                    name="prix"
                    id="prix"
                    value="{{ old('prix', $categorie->prix ?? '') }}"
                    min="0"
                    step="1"
                    required
                    placeholder="Ex. : 5000"
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 pr-16 text-sm shadow-sm outline-none transition focus:border-purple-500 focus:ring-4 focus:ring-purple-100 @error('prix') border-rose-500 @enderror"
                >

                <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-semibold text-slate-400">
                    FCFA
                </span>
            </div>

            @error('prix')
                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="quantite_totale" class="block text-sm font-semibold text-slate-700 mb-2">
                Quantité totale <span class="text-rose-500">*</span>
            </label>

            <input
                type="number"
                name="quantite_totale"
                id="quantite_totale"
                value="{{ old('quantite_totale', $categorie->quantite_totale ?? '') }}"
                min="1"
                step="1"
                required
                placeholder="Ex. : 200"
                class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm shadow-sm outline-none transition focus:border-purple-500 focus:ring-4 focus:ring-purple-100 @error('quantite_totale') border-rose-500 @enderror"
            >

            @error('quantite_totale')
                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
            @enderror

            <p class="mt-1 text-xs text-slate-400">
                Nombre maximal de billets pour cette catégorie.
            </p>
        </div>
    </div>

    {{-- Actions --}}
    <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:justify-end">

        <a
            href="{{ route('categories-billets.index') }}"
            class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50"
        >
            <i class="fa-solid fa-arrow-left"></i>
            Annuler
        </a>

        <button
            type="submit"
            @disabled($evenements->isEmpty())
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-purple-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-purple-700 focus:outline-none focus:ring-4 focus:ring-purple-200 disabled:cursor-not-allowed disabled:opacity-50"
        >
            <i class="fa-solid {{ isset($categorie) ? 'fa-floppy-disk' : 'fa-plus' }}"></i>

            {{ isset($categorie) ? 'Enregistrer les modifications' : 'Créer la catégorie' }}
        </button>
    </div>

</div>
