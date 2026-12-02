
{{-- resources/views/utilisateurs/_form.blade.php --}}

@php
    $modification = isset($utilisateur) && $utilisateur->exists;
    $statutActuel = old('statut_compte', $utilisateur->statut_compte ?? 'actif');
@endphp

<div class="space-y-7">

    {{-- Informations personnelles --}}
    <section>
        <div class="mb-5 flex items-start gap-3">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-purple-100 text-purple-700">
                <i class="fa-solid fa-user text-lg"></i>
            </div>
            <div>
                <h2 class="text-base font-bold text-slate-800">
                    Informations personnelles
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Renseignez les coordonnées de l'utilisateur.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

            {{-- Nom --}}
            <div>
                <label for="nom" class="mb-2 block text-sm font-semibold text-slate-700">
                    Nom <span class="text-rose-500">*</span>
                </label>
                <input
                    id="nom"
                    name="nom"
                    type="text"
                    value="{{ old('nom', $utilisateur->nom ?? '') }}"
                    maxlength="255"
                    autocomplete="family-name"
                    required
                    class="w-full rounded-xl border px-4 py-3 text-sm outline-none transition
                    {{ $errors->has('nom') ? 'border-rose-400 bg-rose-50' : 'border-slate-200 bg-slate-50 focus:border-purple-500 focus:bg-white focus:ring-4 focus:ring-purple-100' }}"
                    placeholder="Ex. Kouamé"
                >
                @error('nom')
                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Prénom --}}
            <div>
                <label for="prenom" class="mb-2 block text-sm font-semibold text-slate-700">
                    Prénom <span class="text-rose-500">*</span>
                </label>
                <input
                    id="prenom"
                    name="prenom"
                    type="text"
                    value="{{ old('prenom', $utilisateur->prenom ?? '') }}"
                    maxlength="255"
                    autocomplete="given-name"
                    required
                    class="w-full rounded-xl border px-4 py-3 text-sm outline-none transition
                    {{ $errors->has('prenom') ? 'border-rose-400 bg-rose-50' : 'border-slate-200 bg-slate-50 focus:border-purple-500 focus:bg-white focus:ring-4 focus:ring-purple-100' }}"
                    placeholder="Ex. Christ"
                >
                @error('prenom')
                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Adresse e-mail --}}
            <div>
                <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">
                    Adresse e-mail <span class="text-rose-500">*</span>
                </label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email', $utilisateur->email ?? '') }}"
                    maxlength="255"
                    autocomplete="email"
                    required
                    class="w-full rounded-xl border px-4 py-3 text-sm outline-none transition
                    {{ $errors->has('email') ? 'border-rose-400 bg-rose-50' : 'border-slate-200 bg-slate-50 focus:border-purple-500 focus:bg-white focus:ring-4 focus:ring-purple-100' }}"
                    placeholder="nom@exemple.com"
                >
                @error('email')
                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Téléphone --}}
            <div>
                <label for="telephone" class="mb-2 block text-sm font-semibold text-slate-700">
                    Téléphone <span class="text-rose-500">*</span>
                </label>
                <input
                    id="telephone"
                    name="telephone"
                    type="tel"
                    value="{{ old('telephone', $utilisateur->telephone ?? '') }}"
                    maxlength="30"
                    autocomplete="tel"
                    required
                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-purple-500 focus:bg-white focus:ring-4 focus:ring-purple-100"
                    placeholder="+225 07 00 00 00 00"
                >
                @error('telephone')
                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

        </div>
    </section>

    <div class="border-t border-slate-100"></div>

    {{-- Compte utilisateur --}}
    <section>
        <div class="mb-5 flex items-start gap-3">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-violet-100 text-violet-700">
                <i class="fa-solid fa-shield-halved text-lg"></i>
            </div>
            <div>
                <h2 class="text-base font-bold text-slate-800">
                    Paramètres du compte
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Définissez le rôle, le statut et les informations de connexion.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

            {{-- Rôle initial : uniquement à la création --}}
            @if(!$modification)
                <div class="sm:col-span-2">
                    <label for="id_role" class="mb-2 block text-sm font-semibold text-slate-700">
                        Rôle de l'utilisateur <span class="text-rose-500">*</span>
                    </label>

                    <select
                        id="id_role"
                        name="id_role"
                        required
                        class="w-full rounded-xl border px-4 py-3 text-sm outline-none transition
                        {{ $errors->has('id_role') ? 'border-rose-400 bg-rose-50' : 'border-slate-200 bg-slate-50 focus:border-purple-500 focus:bg-white focus:ring-4 focus:ring-purple-100' }}"
                    >
                        <option value="">Sélectionnez un rôle</option>

                        @foreach($roles as $role)
                            <option
                                value="{{ $role->id_role }}"
                                @selected(old('id_role') == $role->id_role)
                            >
                                {{ match($role->libelle_role) {
                                    'administrateur' => 'Administrateur',
                                    'organisateur' => 'Organisateur',
                                    'agent_controle' => 'Agent de contrôle',
                                    default => ucfirst($role->libelle_role),
                                } }}
                            </option>
                        @endforeach
                    </select>

                    @error('id_role')
                        <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                    @enderror

                    <p class="mt-2 text-xs leading-5 text-slate-500">
                        Sélectionnez le rôle initial de cet utilisateur.
                        Vous pourrez lui attribuer d'autres rôles ultérieurement.
                    </p>
                </div>
            @endif

            {{-- Statut du compte --}}
            <div>
                <label for="statut_compte" class="mb-2 block text-sm font-semibold text-slate-700">
                    Statut du compte <span class="text-rose-500">*</span>
                </label>
                <select
                    id="statut_compte"
                    name="statut_compte"
                    required
                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-purple-500 focus:bg-white focus:ring-4 focus:ring-purple-100"
                >
                    <option value="actif" @selected($statutActuel === 'actif')>
                        Actif
                    </option>
                    <option value="inactif" @selected($statutActuel === 'inactif')>
                        Inactif
                    </option>
                    <option value="suspendu" @selected($statutActuel === 'suspendu')>
                        Suspendu
                    </option>
                </select>
                @error('statut_compte')
                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Mot de passe --}}
            <div>
                <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">
                    Mot de passe
                    @unless($modification)
                        <span class="text-rose-500">*</span>
                    @endunless
                </label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    minlength="8"
                    autocomplete="new-password"
                    @unless($modification) required @endunless
                    class="w-full rounded-xl border px-4 py-3 text-sm outline-none transition
                    {{ $errors->has('password') ? 'border-rose-400 bg-rose-50' : 'border-slate-200 bg-slate-50 focus:border-purple-500 focus:bg-white focus:ring-4 focus:ring-purple-100' }}"
                    placeholder="{{ $modification ? 'Nouveau mot de passe (facultatif)' : '8 caractères minimum' }}"
                >

                @if($modification)
                    <p class="mt-2 text-xs leading-5 text-slate-500">
                        Laissez vide pour conserver le mot de passe actuel.
                    </p>
                @endif

                @error('password')
                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Confirmation du mot de passe --}}
            <div class="sm:col-span-2">
                <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-slate-700">
                    Confirmer le mot de passe
                    @unless($modification)
                        <span class="text-rose-500">*</span>
                    @endunless
                </label>
                <input
                    id="password_confirmation"
                    name="password_confirmation"
                    type="password"
                    minlength="8"
                    autocomplete="new-password"
                    @unless($modification) required @endunless
                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-purple-500 focus:bg-white focus:ring-4 focus:ring-purple-100"
                    placeholder="Saisissez à nouveau le mot de passe"
                >
            </div>

        </div>
    </section>

    {{-- Erreurs générales --}}
    @if($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">
            <p class="font-bold">Vérifiez les informations saisies.</p>
            <p class="mt-1">Certains champs nécessitent une correction.</p>
        </div>
    @endif

    {{-- Actions --}}
    <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">
        <a
            href="{{ route('utilisateurs.index') }}"
            class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50"
        >
            <i class="fa-solid fa-arrow-left"></i>
            Annuler
        </a>

        <button
            type="submit"
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-purple-700 to-fuchsia-600 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-purple-200 transition hover:-translate-y-0.5 hover:shadow-xl"
        >
            <i class="fa-solid fa-floppy-disk"></i>
            {{ $modification ? 'Enregistrer les modifications' : 'Créer l’utilisateur' }}
        </button>
    </div>

</div>
