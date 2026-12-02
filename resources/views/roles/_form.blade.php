
<div class="space-y-6">

    {{-- Libellé du rôle --}}
    <div>
        <label for="libelle_role" class="mb-2 block text-sm font-semibold text-slate-700">
            Libellé du rôle <span class="text-rose-500">*</span>
        </label>

        <input
            id="libelle_role"
            name="libelle_role"
            type="text"
            value="{{ old('libelle_role', $role->libelle_role ?? '') }}"
            maxlength="50"
            placeholder="Ex. : administrateur, client..."
            required
            autofocus
            class="w-full rounded-xl border px-4 py-3 text-sm text-slate-800 shadow-sm outline-none transition
                placeholder:text-slate-400
                focus:border-purple-500 focus:ring-4 focus:ring-purple-100
                @error('libelle_role') border-rose-400 bg-rose-50 @else border-slate-300 bg-white @enderror"
        >

        @error('libelle_role')
            <p class="mt-2 flex items-center gap-2 text-sm text-rose-600">
                <i class="fa-solid fa-circle-exclamation"></i>
                {{ $message }}
            </p>
        @enderror

        <p class="mt-2 text-xs text-slate-500">
            Le libellé doit être unique et ne pas dépasser 50 caractères.
        </p>
    </div>

    {{-- Description --}}
    <div>
        <label for="description" class="mb-2 block text-sm font-semibold text-slate-700">
            Description
            <span class="font-normal text-slate-400">(facultatif)</span>
        </label>

        <textarea
            id="description"
            name="description"
            rows="4"
            maxlength="255"
            placeholder="Décrivez brièvement les responsabilités de ce rôle..."
            class="w-full resize-y rounded-xl border px-4 py-3 text-sm text-slate-800 shadow-sm outline-none transition
                placeholder:text-slate-400
                focus:border-purple-500 focus:ring-4 focus:ring-purple-100
                @error('description') border-rose-400 bg-rose-50 @else border-slate-300 bg-white @enderror"
        >{{ old('description', $role->description ?? '') }}</textarea>

        @error('description')
            <p class="mt-2 flex items-center gap-2 text-sm text-rose-600">
                <i class="fa-solid fa-circle-exclamation"></i>
                {{ $message }}
            </p>
        @enderror

        <p class="mt-2 text-xs text-slate-500">
            255 caractères maximum.
        </p>
    </div>

    {{-- Actions --}}
    <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">

        <a href="{{ route('roles.index') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300
                  bg-white px-5 py-3 text-sm font-semibold text-slate-600
                  transition hover:bg-slate-50">
            <i class="fa-solid fa-arrow-left"></i>
            Annuler
        </a>

        <button type="submit"
                class="inline-flex items-center justify-center gap-2 rounded-xl
                       bg-purple-600 px-5 py-3 text-sm font-semibold text-white shadow-sm
                       transition hover:bg-purple-700 hover:shadow-md">
            <i class="fa-solid fa-floppy-disk"></i>
            {{ isset($role) ? 'Enregistrer les modifications' : 'Créer le rôle' }}
        </button>

    </div>
</div>
