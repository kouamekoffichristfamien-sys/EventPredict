
<x-guest-layout title="Confirmation du mot de passe">

    <div class="ep-form-heading">
        <span class="ep-eyebrow">SÉCURITÉ DU COMPTE</span>
        <h2>Confirmez votre identité 🔐</h2>
        <p>
            Cette zone est protégée. Pour continuer,
            confirmez votre mot de passe.
        </p>
    </div>

    @if ($errors->any())
        <div class="ep-alert" role="alert">
            <strong>Vérification impossible.</strong>
            <p>Vérifiez votre mot de passe et réessayez.</p>
        </div>
    @endif

    <form method="POST" action="{{ route('password.confirm') }}" class="ep-form">
        @csrf

        <div class="ep-field">
            <x-input-label
                for="password"
                value="Mot de passe"
                class="ep-label"
            />

            <x-text-input
                id="password"
                class="ep-input"
                type="password"
                name="password"
                placeholder="Saisissez votre mot de passe"
                required
                autofocus
                autocomplete="current-password"
            />

            <x-input-error
                :messages="$errors->get('password')"
                class="ep-error"
            />
        </div>

        @if (Route::has('password.request'))
            <div class="text-right">
                <a href="{{ route('password.request') }}" class="ep-link">
                    Mot de passe oublié ?
                </a>
            </div>
        @endif

        <button type="submit" class="ep-button">
            <span>Confirmer mon identité</span>
            <span aria-hidden="true">→</span>
        </button>
    </form>

    <div class="ep-divider">
        <span>PROTECTION DU COMPTE</span>
    </div>

    <p class="ep-switch">
        <a href="{{ route('login') }}" class="ep-link">
            Retour à la connexion
        </a>
    </p>

</x-guest-layout>
