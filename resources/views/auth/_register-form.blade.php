<div class="ep-form-heading">
    <span class="ep-eyebrow">REJOIGNEZ EVENTPREDICT</span>
    <h2>Créez votre compte <span aria-hidden="true">✨</span></h2>
    <p>Quelques informations suffisent pour commencer.</p>
</div>
@if ($errors->any() && request()->routeIs('register'))
    <div class="ep-alert" role="alert"><strong>Vérifiez votre formulaire.</strong><p>Certains champs nécessitent votre attention.</p></div>
@endif
<form method="POST" action="{{ route('register') }}" class="ep-form">
    @csrf
    <div class="ep-field"><label for="register_nom" class="ep-label">Nom</label><div class="ep-input-wrap"><i class="fa-regular fa-user"></i><input id="register_nom" class="ep-input" type="text" name="nom" value="{{ old('nom') }}" placeholder="Votre nom" required autocomplete="family-name"></div><x-input-error :messages="$errors->get('nom')" class="ep-error" /></div>
    <div class="ep-field"><label for="register_prenom" class="ep-label">Prénom</label><div class="ep-input-wrap"><i class="fa-regular fa-user"></i><input id="register_prenom" class="ep-input" type="text" name="prenom" value="{{ old('prenom') }}" placeholder="Votre prénom" required autocomplete="given-name"></div><x-input-error :messages="$errors->get('prenom')" class="ep-error" /></div>
    <div class="ep-field"><label for="register_telephone" class="ep-label">Numéro de téléphone</label><div class="ep-input-wrap"><i class="fa-solid fa-phone"></i><input id="register_telephone" class="ep-input" type="tel" name="telephone" value="{{ old('telephone') }}" placeholder="Ex. : 0700000000" required autocomplete="tel"></div><x-input-error :messages="$errors->get('telephone')" class="ep-error" /></div>
    <div class="ep-field"><label for="register_email" class="ep-label">Adresse e-mail</label><div class="ep-input-wrap"><i class="fa-regular fa-envelope"></i><input id="register_email" class="ep-input" type="email" name="email" value="{{ old('email') }}" placeholder="vous@exemple.com" required autocomplete="username"></div><x-input-error :messages="$errors->get('email')" class="ep-error" /></div>
    <div class="ep-field"><label for="register_password" class="ep-label">Mot de passe</label><div class="ep-input-wrap"><i class="fa-solid fa-lock"></i><input id="register_password" class="ep-input ep-password-input" type="password" name="password" placeholder="Choisissez un mot de passe" required autocomplete="new-password"><button type="button" class="ep-password-toggle" aria-label="Afficher le mot de passe" data-password-toggle="register_password"><i class="fa-regular fa-eye"></i></button></div><x-input-error :messages="$errors->get('password')" class="ep-error" /></div>
    <div class="ep-field"><label for="register_password_confirmation" class="ep-label">Confirmer le mot de passe</label><div class="ep-input-wrap"><i class="fa-solid fa-lock"></i><input id="register_password_confirmation" class="ep-input ep-password-input" type="password" name="password_confirmation" placeholder="Saisissez à nouveau le mot de passe" required autocomplete="new-password"><button type="button" class="ep-password-toggle" aria-label="Afficher le mot de passe" data-password-toggle="register_password_confirmation"><i class="fa-regular fa-eye"></i></button></div><x-input-error :messages="$errors->get('password_confirmation')" class="ep-error" /></div>
    <button type="submit" class="ep-button"><span>Créer mon compte</span><i class="fa-solid fa-arrow-right"></i></button>
</form>
<div class="ep-divider"><span>DÉJÀ MEMBRE ?</span></div>
<p class="ep-switch">Vous avez déjà un compte ? <button type="button" class="ep-link ep-switch-button" @click="show('login')">Se connecter</button></p>
