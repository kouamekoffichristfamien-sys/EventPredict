
@csrf
@method('PUT')

@php
    $statuts = [
        'valide' => 'Valide',
        'utilise' => 'Utilisé',
        'annule' => 'Annulé',
        'expire' => 'Expiré',
    ];

    $statutActuel = $billet->statut_billet;
@endphp

<div class="space-y-6">

    <div>
        <label for="statut_billet" class="mb-2 block text-sm font-semibold text-slate-700">
            Statut du billet <span class="text-rose-500">*</span>
        </label>

        <select
            name="statut_billet"
            id="statut_billet"
            required
            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm shadow-sm outline-none transition focus:border-purple-500 focus:ring-4 focus:ring-purple-100 @error('statut_billet') border-rose-500 @enderror"
        >
            @foreach ($statuts as $valeur => $libelle)
                <option
                    value="{{ $valeur }}"
                    @selected(old('statut_billet', $statutActuel) === $valeur)
                    @disabled($statutActuel === 'utilise' && $valeur !== 'utilise')
                >
                    {{ $libelle }}
                    @if ($statutActuel === 'utilise' && $valeur !== 'utilise')
                        — Indisponible
                    @endif
                </option>
            @endforeach
        </select>

        @error('statut_billet')
            <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="rounded-xl border border-amber-200 bg-amber-50 p-4">
        <div class="flex items-start gap-3">
            <i class="fa-solid fa-triangle-exclamation mt-0.5 text-amber-600"></i>

            <div>
                <p class="text-sm font-bold text-amber-900">
                    Attention aux changements de statut
                </p>

                <p class="mt-1 text-sm leading-6 text-amber-800">
                    Un billet déjà utilisé ne peut pas redevenir valide.
                    Toute modification doit correspondre à la situation réelle du billet.
                </p>
            </div>
        </div>
    </div>

    <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:justify-end">

        <a
            href="{{ route('billets.show', $billet->id_billet) }}"
            class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50"
        >
            <i class="fa-solid fa-arrow-left"></i>
            Annuler
        </a>

        <button
            type="submit"
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-purple-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-purple-700 focus:outline-none focus:ring-4 focus:ring-purple-200"
        >
            <i class="fa-solid fa-floppy-disk"></i>
            Enregistrer le statut
        </button>

    </div>
</div>
