
<x-guest-layout title="Réinitialisation du mot de passe">

    <div class="ep-form-heading">
        <span class="ep-eyebrow">NOUVEAU DÉPART</span>
        <h2>Choisissez un nouveau mot de passe ✨</h2>
        <p>
            Créez un nouveau mot de passe pour sécuriser
            votre compte EventPredict.
        </p>
    </div>

    @if ($errors->any())
        <div class="ep-alert" role="alert">
            <strong>Réinitialisation impossible.</strong>
            <p>Vérifiez les informations saisies puis réessayez.</p>
        </div>
    @endif

    <form method="POST" action="{{ route('password.store') }}" class="ep-form">
        @csrf

        <input
            type="hidden"
            name="token"
            value="{{ $request->route('token') }}"
        >

        <div class="ep-field">
            <x-input-label
                for="email"
                value="Adresse e-mail"
                class="ep-label"
            />

            <x-text-input
                id="email"
                class="ep-input"
                type="email"
                name="email"
                :value="old('email', $request->email)"
                placeholder="vous@exemple.com"
                required
                autofocus
                autocomplete="username"
            />

            <x-input-error
                :messages="$errors->get('email')"
                class="ep-error"
            />
        </div>

        <div class="ep-field">
            <x-input-label
                for="password"
                value="Nouveau mot de passe"
                class="ep-label"
            />

            <x-text-input
                id="password"
                class="ep-input"
                type="password"
                name="password"
                placeholder="Choisissez un nouveau mot de passe"
                required
                autocomplete="new-password"
            />

            <x-input-error
                :messages="$errors->get('password')"
                class="ep-error"
            />
        </div>

        <div class="ep-field">
            <x-input-label
                for="password_confirmation"
                value="Confirmer le nouveau mot de passe"
                class="ep-label"
            />

            <x-text-input
                id="password_confirmation"
                class="ep-input"
                type="password"
                name="password_confirmation"
                placeholder="Saisissez à nouveau le mot de passe"
                required
                autocomplete="new-password"
            />

            <x-input-error
                :messages="$errors->get('password_confirmation')"
                class="ep-error"
            />
        </div>

        <button type="submit" class="ep-button">
            <span>Réinitialiser mon mot de passe</span>
            <span aria-hidden="true">→</span>
        </button>
    </form>

    <div class="ep-divider">
        <span>COMPTE EVENTPREDICT</span>
    </div>

    <p class="ep-switch">
        <a href="{{ route('login') }}" class="ep-link">
            Retour à la connexion
        </a>
    </p>

</x-guest-layout>
