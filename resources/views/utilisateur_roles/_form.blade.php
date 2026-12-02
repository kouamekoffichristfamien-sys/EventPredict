
<div class="space-y-6">

    {{-- Introduction --}}
    <div>
        <span class="text-xs font-bold uppercase tracking-widest text-brand-600">
            Gestion des accès
        </span>
        <h2 class="mt-2 text-xl font-bold text-slate-800">
            Informations d’attribution
        </h2>
        <p class="mt-1 text-sm text-slate-500">
            Sélectionnez un utilisateur et le rôle que vous souhaitez lui attribuer.
        </p>
    </div>

    {{-- Erreurs --}}
    @if($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-rose-800">
            <div class="flex items-center gap-2 font-semibold">
                <i class="fa-solid fa-circle-exclamation"></i>
                Vérifiez les informations saisies.
            </div>
            <ul class="mt-2 list-inside list-disc space-y-1 text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Utilisateur --}}
    <div>
        <label for="id_utilisateur" class="mb-2 block text-sm font-semibold text-slate-700">
            Utilisateur <span class="text-rose-500">*</span>
        </label>

        <select
            id="id_utilisateur"
            name="id_utilisateur"
            required
            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 shadow-sm outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-100 @error('id_utilisateur') border-rose-500 @enderror"
        >
            <option value="">Sélectionner un utilisateur</option>

            @foreach($utilisateurs as $utilisateur)
                <option
                    value="{{ $utilisateur->id }}"
                    @selected((string) old('id_utilisateur') === (string) $utilisateur->id)
                >
                    {{ $utilisateur->nom }} {{ $utilisateur->prenom }}
                    — {{ $utilisateur->email }}
                </option>
            @endforeach
        </select>

        @error('id_utilisateur')
            <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
        @enderror

        <p class="mt-2 text-xs text-slate-500">
            Choisissez le compte auquel vous souhaitez associer un rôle.
        </p>
    </div>

    {{-- Rôle --}}
    <div>
        <label for="id_role" class="mb-2 block text-sm font-semibold text-slate-700">
            Rôle à attribuer <span class="text-rose-500">*</span>
        </label>

        <select
            id="id_role"
            name="id_role"
            required
            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 shadow-sm outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-100 @error('id_role') border-rose-500 @enderror"
        >
            <option value="">Sélectionner un rôle</option>

            @foreach($roles as $role)
                <option
                    value="{{ $role->id_role }}"
                    @selected((string) old('id_role') === (string) $role->id_role)
                >
                    {{ ucfirst($role->libelle_role) }}
                </option>
            @endforeach
        </select>

        @error('id_role')
            <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
        @enderror

        <p class="mt-2 text-xs text-slate-500">
            Le rôle détermine les fonctionnalités auxquelles l’utilisateur peut accéder.
        </p>
    </div>

    {{-- Information de sécurité --}}
    <div class="flex gap-3 rounded-xl border border-purple-100 bg-purple-50 p-4">
        <i class="fa-solid fa-shield-halved mt-0.5 text-lg text-brand-600"></i>
        <p class="text-sm leading-relaxed text-purple-900">
            L’attribution d’un rôle modifie les autorisations du compte.
            Vérifiez votre sélection avant de confirmer.
        </p>
    </div>

    {{-- Actions --}}
    <div class="flex flex-wrap gap-3 border-t border-slate-100 pt-5">
        <button
            type="submit"
            class="inline-flex items-center gap-2 rounded-xl bg-brand-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700 focus:outline-none focus:ring-4 focus:ring-brand-200"
        >
            <i class="fa-solid fa-user-check"></i>
            Attribuer le rôle
        </button>

        <a
            href="{{ route('utilisateur-roles.index') }}"
            class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50"
        >
            Annuler
        </a>
    </div>

</div>
