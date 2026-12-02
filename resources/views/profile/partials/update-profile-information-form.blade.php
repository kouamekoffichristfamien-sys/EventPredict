
<section>
    <header class="mb-6">
        <h3 class="text-base font-semibold text-gray-900">
            Vos coordonnées
        </h3>
        <p class="mt-1 text-sm leading-6 text-gray-500">
            Assurez-vous que vos informations sont correctes et à jour.
        </p>
    </header>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-5">
        @csrf
        @method('patch')

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div>
                <x-input-label for="nom" value="Nom" />

                <x-text-input
                    id="nom"
                    name="nom"
                    type="text"
                    class="mt-1.5 block w-full rounded-xl border-gray-300
                           shadow-sm transition focus:border-fuchsia-500
                           focus:ring-fuchsia-500"
                    :value="old('nom', $user->nom)"
                    maxlength="100"
                    required
                    autocomplete="family-name"
                />

                <x-input-error class="mt-2" :messages="$errors->get('nom')" />
            </div>

            <div>
                <x-input-label for="prenom" value="Prénom" />

                <x-text-input
                    id="prenom"
                    name="prenom"
                    type="text"
                    class="mt-1.5 block w-full rounded-xl border-gray-300
                           shadow-sm transition focus:border-fuchsia-500
                           focus:ring-fuchsia-500"
                    :value="old('prenom', $user->prenom)"
                    maxlength="100"
                    required
                    autocomplete="given-name"
                />

                <x-input-error class="mt-2" :messages="$errors->get('prenom')" />
            </div>
        </div>

        <div>
            <x-input-label for="email" value="Adresse e-mail" />

            <x-text-input
                id="email"
                name="email"
                type="email"
                class="mt-1.5 block w-full rounded-xl border-gray-300
                       shadow-sm transition focus:border-fuchsia-500
                       focus:ring-fuchsia-500"
                :value="old('email', $user->email)"
                maxlength="190"
                required
                autocomplete="email"
            />

            <x-input-error class="mt-2" :messages="$errors->get('email')" />
            <p class="mt-1.5 text-xs text-gray-500">
                Utilisez une adresse e-mail valide et accessible.
            </p>
        </div>

        <div>
            <x-input-label for="telephone" value="Numéro de téléphone" />

            <x-text-input
                id="telephone"
                name="telephone"
                type="tel"
                class="mt-1.5 block w-full rounded-xl border-gray-300
                       shadow-sm transition focus:border-fuchsia-500
                       focus:ring-fuchsia-500"
                :value="old('telephone', $user->telephone)"
                maxlength="30"
                required
                autocomplete="tel"
                placeholder="Ex. : +225 07 00 00 00 00"
            />

            <x-input-error class="mt-2" :messages="$errors->get('telephone')" />
            <p class="mt-1.5 text-xs text-gray-500">
                Le numéro doit être unique dans EventPredict.
            </p>
        </div>

        <div class="flex flex-col gap-3 border-t border-gray-100 pt-5
                    sm:flex-row sm:items-center">
            <x-primary-button
                class="justify-center rounded-xl bg-fuchsia-600 px-5 py-3
                       transition hover:bg-fuchsia-700 focus:ring-fuchsia-500"
            >
                Enregistrer les modifications
            </x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition.opacity
                    x-init="setTimeout(() => show = false, 3000)"
                    class="text-sm font-medium text-emerald-600"
                    role="status"
                >
                    ✓ Profil mis à jour avec succès.
                </p>
            @endif
        </div>
    </form>
</section>
