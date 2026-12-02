<div class="ep-form-heading">
    <span class="ep-eyebrow">VOTRE ESPACE PERSONNEL</span>
    <h2>Bon retour ! <span aria-hidden="true">👋</span></h2>
    <p>Connectez-vous pour continuer votre expérience.</p>
</div>

<x-auth-session-status class="ep-status" :status="session('status')" />
@if ($errors->any() && request()->routeIs('login'))
    <div class="ep-alert" role="alert"><strong>Connexion impossible.</strong><p>Vérifiez les informations saisies puis réessayez.</p></div>
@endif

<form method="POST" action="{{ route('login') }}" class="ep-form">
    @csrf
    <div class="ep-field">
        <label for="login_email" class="ep-label">Adresse e-mail</label>
        <div class="ep-input-wrap"><i class="fa-regular fa-envelope"></i><input id="login_email" class="ep-input" type="email" name="email" value="{{ old('email') }}" placeholder="vous@exemple.com" required autocomplete="username"></div>
        <x-input-error :messages="$errors->get('email')" class="ep-error" />
    </div>
    <div class="ep-field">
        <label for="login_password" class="ep-label">Mot de passe</label>
        <div class="ep-input-wrap"><i class="fa-solid fa-lock"></i><input id="login_password" class="ep-input ep-password-input" type="password" name="password" placeholder="Votre mot de passe" required autocomplete="current-password"><button type="button" class="ep-password-toggle" aria-label="Afficher le mot de passe" data-password-toggle="login_password"><i class="fa-regular fa-eye"></i></button></div>
        <x-input-error :messages="$errors->get('password')" class="ep-error" />
    </div>
    <div class="ep-login-options">
        <label for="remember_me" class="ep-remember"><input id="remember_me" type="checkbox" name="remember"><span>Se souvenir de moi</span></label>
        @if (Route::has('password.request'))<a href="{{ route('password.request') }}" class="ep-link">Mot de passe oublié ?</a>@endif
    </div>
    <button type="submit" class="ep-button"><span>Se connecter</span><i class="fa-solid fa-arrow-right"></i></button>
</form>
<div class="ep-divider"><span>NOUVEAU SUR EVENTPREDICT ?</span></div>
<p class="ep-switch">Vous n'avez pas encore de compte ? <button type="button" class="ep-link ep-switch-button" @click="show('register')">Créer un compte</button></p>
