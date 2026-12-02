@php
    $isEdit = isset($prediction);
@endphp

<div class="space-y-8">

    {{-- Événement --}}
    <section>
        <div class="mb-4 flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-purple-100 text-purple-700">
                <i class="fa-solid fa-calendar-days"></i>
            </div>
            <div>
                <h3 class="font-bold text-slate-800">Événement concerné</h3>
                <p class="text-sm text-slate-500">Sélectionne l'événement dont tu veux estimer les ventes.</p>
            </div>
        </div>

        <label for="id_evenement" class="mb-2 block text-sm font-semibold text-slate-700">
            Événement <span class="text-rose-500">*</span>
        </label>

        @if($isEdit)
            <input type="text"
                   value="{{ $prediction->evenement->titre ?? 'Événement supprimé' }}"
                   disabled
                   class="w-full rounded-xl border border-slate-200 bg-slate-100 px-4 py-3 text-slate-500">

            <input type="hidden"
                   name="id_evenement"
                   value="{{ $prediction->id_evenement }}">

            <p class="mt-2 text-xs text-slate-500">
                <i class="fa-solid fa-lock mr-1"></i>
                L'événement associé ne peut pas être modifié.
            </p>
        @else
            <select id="id_evenement"
                    name="id_evenement"
                    required
                    class="w-full rounded-xl border px-4 py-3 text-sm outline-none transition focus:border-purple-500 focus:ring-4 focus:ring-purple-100 @error('id_evenement') border-rose-500 @else border-slate-200 @enderror">
                <option value="">Choisir un événement...</option>

                @foreach($evenements as $evenement)
                    <option value="{{ $evenement->id_evenement }}"
                        @selected(old('id_evenement') == $evenement->id_evenement)>
                        {{ $evenement->titre }}
                    </option>
                @endforeach
            </select>

            @error('id_evenement')
                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
            @enderror
        @endif
    </section>

    {{-- Explication --}}
    <section class="border-t border-slate-100 pt-7">
        <div class="rounded-2xl border border-fuchsia-100 bg-fuchsia-50 p-5">
            <div class="flex items-start gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-fuchsia-100 text-fuchsia-700">
                    <i class="fa-solid fa-brain"></i>
                </div>
                <div class="text-sm text-slate-700">
                    <p class="font-bold text-slate-900">Estimation générée automatiquement</p>
                    <p class="mt-1">
                        Le modèle d'intelligence artificielle calcule le nombre de billets à partir des
                        caractéristiques de l'événement : type, ville, date, capacité, prix moyen,
                        popularité de l'artiste et jours de promotion.
                    </p>
                    <p class="mt-2 text-slate-600">
                        <i class="fa-solid fa-circle-info mr-1"></i>
                        Pour une estimation plus fiable, renseigne le <strong>prix moyen</strong> et le
                        <strong>nombre de jours de promotion</strong> dans la fiche de l'événement.
                        Valeurs par défaut sinon : prix moyen des catégories de billets, 0 jour de promotion.
                    </p>
                    <p class="mt-2 text-slate-600">
                        <i class="fa-solid fa-triangle-exclamation mr-1"></i>
                        Une prédiction est une estimation, pas une garantie de ventes réelles.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Actions --}}
    <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:justify-end">
        <a href="{{ route('predictions.index') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
            <i class="fa-solid fa-xmark"></i>
            Annuler
        </a>

        <button type="submit"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-purple-700 to-fuchsia-700 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-purple-900/20 transition hover:-translate-y-0.5 hover:shadow-xl">
            <i class="fa-solid fa-wand-magic-sparkles"></i>
            {{ $isEdit ? 'Régénérer la prédiction' : 'Générer la prédiction' }}
        </button>
    </div>
</div>
