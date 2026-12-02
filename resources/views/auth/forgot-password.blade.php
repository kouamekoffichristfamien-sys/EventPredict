
<x-guest-layout title="Mot de passe oublié">

    <div class="ep-form-heading">
        <span class="ep-eyebrow">RÉCUPÉRATION DU COMPTE</span>
        <h2>Mot de passe oublié ?</h2>
        <p>
            Cela arrive ! Indiquez votre adresse e-mail.
            Si votre compte est reconnu, vous pourrez recevoir
            un lien pour choisir un nouveau mot de passe.
        </p>
    </div>

    <x-auth-session-status
        class="ep-status"
        :status="session('status')"
    />

    @if ($errors->any())
        <div class="ep-alert" role="alert">
            <strong>Une erreur est survenue.</strong>
            <p>Vérifiez les informations saisies puis réessayez.</p>
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="ep-form">
        @csrf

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
                :value="old('email')"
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

        <button type="submit" class="ep-button">
            <span>Envoyer le lien de réinitialisation</span>
            <span aria-hidden="true">→</span>
        </button>
    </form>

    <div class="ep-divider">
        <span>VOUS AVEZ RETROUVÉ VOTRE MOT DE PASSE ?</span>
    </div>

    <p class="ep-switch">
        <a href="{{ route('login') }}" class="ep-link">
            Retour à la connexion
        </a>
    </p>

</x-guest-layout>
