
<section>
    <header class="mb-6">
        <h3 class="text-base font-semibold text-gray-900">
            Changer le mot de passe
        </h3>
        <p class="mt-1 text-sm leading-6 text-gray-500">
            Choisissez un mot de passe robuste et ne le partagez avec personne.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="space-y-5">
        @csrf
        @method('put')

        <div>
            <x-input-label
                for="update_password_current_password"
                value="Mot de passe actuel"
            />

            <x-text-input
                id="update_password_current_password"
                name="current_password"
                type="password"
                class="mt-1.5 block w-full rounded-xl border-gray-300
                       shadow-sm focus:border-fuchsia-500 focus:ring-fuchsia-500"
                autocomplete="current-password"
                required
            />

            <x-input-error
                class="mt-2"
                :messages="$errors->updatePassword->get('current_password')"
            />
        </div>

        <div>
            <x-input-label
                for="update_password_password"
                value="Nouveau mot de passe"
            />

            <x-text-input
                id="update_password_password"
                name="password"
                type="password"
                class="mt-1.5 block w-full rounded-xl border-gray-300
                       shadow-sm focus:border-fuchsia-500 focus:ring-fuchsia-500"
                autocomplete="new-password"
                required
            />

            <x-input-error
                class="mt-2"
                :messages="$errors->updatePassword->get('password')"
            />
        </div>

        <div>
            <x-input-label
                for="update_password_password_confirmation"
                value="Confirmer le nouveau mot de passe"
            />

            <x-text-input
                id="update_password_password_confirmation"
                name="password_confirmation"
                type="password"
                class="mt-1.5 block w-full rounded-xl border-gray-300
                       shadow-sm focus:border-fuchsia-500 focus:ring-fuchsia-500"
                autocomplete="new-password"
                required
            />

            <x-input-error
                class="mt-2"
                :messages="$errors->updatePassword->get('password_confirmation')"
            />
        </div>

        <div class="flex flex-col gap-3 border-t border-gray-100 pt-5
                    sm:flex-row sm:items-center">
            <x-primary-button
                class="justify-center rounded-xl bg-fuchsia-600 px-5 py-3
                       transition hover:bg-fuchsia-700 focus:ring-fuchsia-500"
            >
                Mettre à jour le mot de passe
            </x-primary-button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition.opacity
                    x-init="setTimeout(() => show = false, 3000)"
                    class="text-sm font-medium text-emerald-600"
                    role="status"
                >
                    ✓ Mot de passe mis à jour.
                </p>
            @endif
        </div>
    </form>
</section>
