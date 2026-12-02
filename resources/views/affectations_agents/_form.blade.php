
@csrf

<div class="space-y-6">
    {{-- Agent de contrôle --}}
    <div>
        <label for="id_utilisateur"
               class="mb-2 block text-sm font-semibold text-slate-700">
            Agent de contrôle <span class="text-rose-500">*</span>
        </label>

        <div class="relative">
            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                <i class="fa-solid fa-user-shield"></i>
            </div>

            <select
                name="id_utilisateur"
                id="id_utilisateur"
                required
                class="w-full rounded-xl border bg-white py-3 pl-11 pr-4 text-sm text-slate-700 shadow-sm outline-none transition focus:border-purple-500 focus:ring-4 focus:ring-purple-100 @error('id_utilisateur') border-rose-400 @else border-slate-200 @enderror"
            >
                <option value="">Sélectionner un agent</option>

                @foreach ($agents as $agent)
                    <option
                        value="{{ $agent->id }}"
                        @selected((string) old('id_utilisateur', $affectation->id_utilisateur ?? '') === (string) $agent->id)
                    >
                        {{ $agent->nom }}
                        {{ $agent->prenom ?? '' }}
                        — ID {{ $agent->id }}
                    </option>
                @endforeach
            </select>
        </div>

        @error('id_utilisateur')
            <p class="mt-2 flex items-center gap-2 text-sm text-rose-600">
                <i class="fa-solid fa-circle-exclamation"></i>
                {{ $message }}
            </p>
        @enderror

        <p class="mt-2 text-xs text-slate-500">
            Seuls les utilisateurs possédant le rôle « agent_controle » sont proposés.
        </p>
    </div>

    {{-- Événement --}}
    <div>
        <label for="id_evenement"
               class="mb-2 block text-sm font-semibold text-slate-700">
            Événement <span class="text-rose-500">*</span>
        </label>

        <div class="relative">
            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                <i class="fa-solid fa-calendar-days"></i>
            </div>

            <select
                name="id_evenement"
                id="id_evenement"
                required
                class="w-full rounded-xl border bg-white py-3 pl-11 pr-4 text-sm text-slate-700 shadow-sm outline-none transition focus:border-purple-500 focus:ring-4 focus:ring-purple-100 @error('id_evenement') border-rose-400 @else border-slate-200 @enderror"
            >
                <option value="">Sélectionner un événement</option>

                @foreach ($evenements as $evenement)
                    <option
                        value="{{ $evenement->id_evenement }}"
                        @selected((string) old('id_evenement', $affectation->id_evenement ?? '') === (string) $evenement->id_evenement)
                    >
                        {{ $evenement->titre }}
                    </option>
                @endforeach
            </select>
        </div>

        @error('id_evenement')
            <p class="mt-2 flex items-center gap-2 text-sm text-rose-600">
                <i class="fa-solid fa-circle-exclamation"></i>
                {{ $message }}
            </p>
        @enderror
    </div>

    {{-- Actions --}}
    <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">
        <a
            href="{{ route('affectations-agents.index') }}"
            class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50"
        >
            <i class="fa-solid fa-arrow-left"></i>
            Annuler
        </a>

        <button
            type="submit"
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-purple-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-purple-700 hover:shadow-md focus:outline-none focus:ring-4 focus:ring-purple-200"
        >
            <i class="fa-solid {{ isset($affectation) ? 'fa-floppy-disk' : 'fa-user-plus' }}"></i>
            {{ isset($affectation) ? 'Enregistrer les modifications' : 'Affecter l’agent' }}
        </button>
    </div>
</div>
