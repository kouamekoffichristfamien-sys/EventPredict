
<section>
    <header class="mb-5">
        <h3 class="text-base font-semibold text-gray-900">
            Supprimer définitivement mon compte
        </h3>

        <p class="mt-2 text-sm leading-6 text-gray-600">
            Cette action est irréversible. Vous perdrez l'accès à votre compte
            EventPredict et les données associées pourront être supprimées.
            Assurez-vous de vouloir continuer avant de confirmer.
        </p>
    </header>

    <x-danger-button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="rounded-xl px-5 py-3"
    >
        Supprimer mon compte
    </x-danger-button>

    <x-modal
        name="confirm-user-deletion"
        :show="$errors->userDeletion->isNotEmpty()"
        focusable
    >
        <form
            method="post"
            action="{{ route('profile.destroy') }}"
            class="p-6 sm:p-8"
        >
            @csrf
            @method('delete')

            <div class="mb-5 flex h-12 w-12 items-center justify-center
                        rounded-xl bg-red-100 text-xl font-bold text-red-600">
                !
            </div>

            <h2 class="text-xl font-bold text-gray-900">
                Confirmer la suppression du compte
            </h2>

            <p class="mt-2 text-sm leading-6 text-gray-600">
                Pour votre sécurité, saisissez votre mot de passe actuel.
                Cette opération vous déconnectera et supprimera votre compte.
            </p>

            <div class="mt-6">
                <x-input-label for="delete_account_password" value="Mot de passe actuel" />

                <x-text-input
                    id="delete_account_password"
                    name="password"
                    type="password"
                    class="mt-1.5 block w-full rounded-xl border-gray-300
                           shadow-sm focus:border-red-500 focus:ring-red-500"
                    placeholder="Saisissez votre mot de passe"
                    autocomplete="current-password"
                    required
                />

                <x-input-error
                    class="mt-2"
                    :messages="$errors->userDeletion->get('password')"
                />
            </div>

            <div class="mt-7 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <x-secondary-button
                    type="button"
                    x-on:click="$dispatch('close')"
                    class="justify-center rounded-xl px-5 py-3"
                >
                    Annuler
                </x-secondary-button>

                <x-danger-button class="justify-center rounded-xl px-5 py-3">
                    Supprimer définitivement
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</section>
