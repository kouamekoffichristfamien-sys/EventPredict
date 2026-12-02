{{--
    EventPredict — Inscription / Connexion avec panneaux coulissants.
    Les deux formulaires sont dans la même page ; les routes /login et /register
    restent valides (URL mise à jour sans rechargement via l'API History).
--}}
@php
    $mode = $mode ?? 'register';
    $bag = $errors->getBag('default');
    $none = new \Illuminate\Support\MessageBag;
    $loginErrors = $mode === 'login' ? $bag : $none;
    $registerErrors = $mode === 'register' ? $bag : $none;
    $old = fn ($key, $for) => $mode === $for ? old($key) : '';
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $mode === 'login' ? 'Connexion' : 'Inscription' }} | EventPredict</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600;700&family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,700;1,800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak]{display:none !important}</style>
</head>
<body class="ep-sw-body">

{{-- Icônes (sprite) --}}
<svg width="0" height="0" style="position:absolute" aria-hidden="true">
    <symbol id="i-user" viewBox="0 0 24 24"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></symbol>
    <symbol id="i-user-plus" viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6M22 11h-6"/></symbol>
    <symbol id="i-login" viewBox="0 0 24 24"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><path d="m10 17 5-5-5-5"/><path d="M15 12H3"/></symbol>
    <symbol id="i-phone" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></symbol>
    <symbol id="i-mail" viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="3"/><path d="m22 7-10 6L2 7"/></symbol>
    <symbol id="i-lock" viewBox="0 0 24 24"><rect x="4" y="11" width="16" height="10" rx="2.5"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></symbol>
    <symbol id="i-eye" viewBox="0 0 24 24"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></symbol>
    <symbol id="i-eye-off" viewBox="0 0 24 24"><path d="M17.94 17.94A10.1 10.1 0 0 1 12 19c-6.5 0-10-7-10-7a18.5 18.5 0 0 1 5.06-5.94M9.9 5.24A9.1 9.1 0 0 1 12 5c6.5 0 10 7 10 7a18.5 18.5 0 0 1-2.16 3.19M14.12 14.12a3 3 0 1 1-4.24-4.24"/><path d="m2 2 20 20"/></symbol>
    <symbol id="i-arrow" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></symbol>
    <symbol id="i-shield" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></symbol>
    <symbol id="i-chart" viewBox="0 0 24 24"><rect x="4" y="12" width="4" height="8" rx="1" fill="currentColor"/><rect x="10" y="5" width="4" height="15" rx="1" fill="currentColor"/><rect x="16" y="9" width="4" height="11" rx="1" fill="currentColor"/></symbol>
    <symbol id="i-bolt" viewBox="0 0 24 24"><path d="M13 2 4 14h7l-1 8 9-12h-7l1-8z" fill="currentColor"/></symbol>

    <symbol id="ep-ticket" viewBox="0 0 120 80">
        <defs>
            <linearGradient id="ep-ticket-g" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0" stop-color="#c084fc"/>
                <stop offset="1" stop-color="#7c3aed"/>
            </linearGradient>
        </defs>
        <path d="M12 0h96a12 12 0 0 1 12 12v18a10 10 0 0 0 0 20v18a12 12 0 0 1-12 12H12A12 12 0 0 1 0 68V50a10 10 0 0 0 0-20V12A12 12 0 0 1 12 0z" fill="url(#ep-ticket-g)"/>
        <rect x="10" y="9" width="100" height="62" rx="8" fill="none" stroke="#fff" stroke-opacity=".35" stroke-dasharray="3 4"/>
        <polygon points="60,20 65.3,33.2 79.5,34 68.5,43.2 72,57 60,49.4 48,57 51.5,43.2 40.5,34 54.7,33.2" fill="#fff" stroke="#fff" stroke-width="3" stroke-linejoin="round"/>
    </symbol>
</svg>

<div
    class="ep-sw is-{{ $mode }}"
    x-data="epAuth('{{ $mode }}')"
    :class="{ 'is-login': mode === 'login', 'is-register': mode === 'register' }"
    data-login-url="{{ route('login') }}"
    data-register-url="{{ route('register') }}"
    data-title-login="Connexion | EventPredict"
    data-title-register="Inscription | EventPredict"
>

    {{-- ===================== PANNEAU VISUEL ===================== --}}
    <aside class="ep-sw-visual">
        <div class="ep-sw-visual__photo" aria-hidden="true"></div>

        <a href="{{ route('home') }}" class="ep-sw-brand" aria-label="Accueil EventPredict">
            <span class="ep-sw-logo">E<i>.</i></span>
            <span>
                <strong>EventPredict</strong>
                <small>La billetterie intelligente de vos événements</small>
            </span>
        </a>

        <div class="ep-sw-hero">
            <h1 class="ep-sw-title">
                Vivez des<br>
                moments <span class="ep-sw-title__accent">inoubliables
                    <svg viewBox="0 0 420 26" preserveAspectRatio="none" aria-hidden="true">
                        <defs>
                            <linearGradient id="ep-swoosh" x1="0" x2="1">
                                <stop offset="0" stop-color="#a855f7"/>
                                <stop offset="1" stop-color="#f472b6"/>
                            </linearGradient>
                        </defs>
                        <path d="M3 20C110 4 260 2 417 12" fill="none" stroke="url(#ep-swoosh)" stroke-width="5" stroke-linecap="round"/>
                    </svg>
                </span>
            </h1>

            <p class="ep-sw-tagline">Commandez <b>•</b> Participez <b>•</b> Profitez</p>

            <ul class="ep-sw-chips">
                <li><svg class="ep-sw-ico" aria-hidden="true"><use href="#i-shield"/></svg><span>Billets sécurisés</span></li>
                <li><svg class="ep-sw-ico" aria-hidden="true"><use href="#i-chart"/></svg><span>Prédictions IA</span></li>
                <li><svg class="ep-sw-ico" aria-hidden="true"><use href="#i-bolt"/></svg><span>Accès rapide</span></li>
            </ul>
        </div>

        <div class="ep-sw-signature" aria-hidden="true">EventPredict</div>
    </aside>

    {{-- ===================== PANNEAU FORMULAIRE ===================== --}}
    <div class="ep-sw-stage">

        <a href="{{ route('home') }}" class="ep-sw-mobilebrand" aria-label="Accueil EventPredict">
            <span class="ep-sw-logo">E<i>.</i></span>
            <strong>EventPredict</strong>
        </a>

        <section class="ep-sw-card">

            <svg class="ep-sw-ticket ep-sw-ticket--a" aria-hidden="true"><use href="#ep-ticket"/></svg>
            <svg class="ep-sw-ticket ep-sw-ticket--b" aria-hidden="true"><use href="#ep-ticket"/></svg>

            {{-- Onglets --}}
            <div class="ep-sw-tabs" role="tablist">
                <span class="ep-sw-pill" aria-hidden="true"></span>

                <a href="{{ route('register') }}" class="ep-sw-tab ep-sw-tab--register" role="tab"
                   :aria-selected="mode === 'register'" @click.prevent="go('register')">
                    <svg class="ep-sw-ico" aria-hidden="true"><use href="#i-user-plus"/></svg>
                    Inscription
                </a>

                <a href="{{ route('login') }}" class="ep-sw-tab ep-sw-tab--login" role="tab"
                   :aria-selected="mode === 'login'" @click.prevent="go('login')">
                    <svg class="ep-sw-ico" aria-hidden="true"><use href="#i-login"/></svg>
                    Connexion
                </a>
            </div>

            <div class="ep-sw-forms">

                {{-- ---------- INSCRIPTION ---------- --}}
                <section class="ep-sw-pane ep-sw-pane--register"
                         :class="{ 'is-active': mode === 'register' }"
                         @if ($mode !== 'register') inert @endif
                         :inert="mode !== 'register'">

                    <header class="ep-sw-heading">
                        <span class="ep-sw-eyebrow">REJOIGNEZ EVENTPREDICT</span>
                        <h2>Créez votre compte <span aria-hidden="true">✨</span></h2>
                        <p>Quelques informations suffisent pour commencer.</p>
                    </header>

                    @if ($registerErrors->any())
                        <div class="ep-sw-alert" role="alert">
                            <strong>Vérifiez votre formulaire.</strong> Certains champs nécessitent votre attention.
                        </div>
                    @endif

                    <form method="POST" action="{{ route('register') }}" class="ep-sw-form" x-ref="registerForm" @submit="loading = true">
                        @csrf

                        <x-auth-field name="nom" id="register_nom" placeholder="Nom" icon="user"
                                      autocomplete="family-name" :value="$old('nom', 'register')"
                                      :error="$registerErrors->first('nom')" required :autofocus="$mode === 'register'" />

                        <x-auth-field name="prenom" id="register_prenom" placeholder="Prénom" icon="user"
                                      autocomplete="given-name" :value="$old('prenom', 'register')"
                                      :error="$registerErrors->first('prenom')" required />

                        <x-auth-field name="telephone" id="register_telephone" type="tel" placeholder="Numéro de téléphone" icon="phone"
                                      autocomplete="tel" :value="$old('telephone', 'register')"
                                      :error="$registerErrors->first('telephone')" required />

                        <x-auth-field name="email" id="register_email" type="email" placeholder="Adresse e-mail" icon="mail"
                                      autocomplete="username" :value="$old('email', 'register')"
                                      :error="$registerErrors->first('email')" required />

                        <x-auth-field name="password" id="register_password" type="password" placeholder="Mot de passe" icon="lock"
                                      autocomplete="new-password" :password="true"
                                      :error="$registerErrors->first('password')" required />

                        <x-auth-field name="password_confirmation" id="register_password_confirmation" type="password"
                                      placeholder="Confirmer le mot de passe" icon="lock"
                                      autocomplete="new-password" :password="true"
                                      :error="$registerErrors->first('password_confirmation')" required />

                        <button type="submit" class="ep-sw-button" :disabled="loading">
                            <span>Créer mon compte</span>
                            <svg class="ep-sw-ico" aria-hidden="true"><use href="#i-arrow"/></svg>
                        </button>
                    </form>

                    <div class="ep-sw-divider"><span>DÉJÀ MEMBRE ?</span></div>

                    <p class="ep-sw-switch">
                        Vous avez déjà un compte ?
                        <a href="{{ route('login') }}" @click.prevent="go('login')">Se connecter</a>
                    </p>
                </section>

                {{-- ---------- CONNEXION ---------- --}}
                <section class="ep-sw-pane ep-sw-pane--login"
                         :class="{ 'is-active': mode === 'login' }"
                         @if ($mode !== 'login') inert @endif
                         :inert="mode !== 'login'">

                    <header class="ep-sw-heading">
                        <span class="ep-sw-eyebrow">VOTRE ESPACE PERSONNEL</span>
                        <h2>Bon retour ! <span aria-hidden="true">👋</span></h2>
                        <p>Connectez-vous pour continuer votre expérience.</p>
                    </header>

                    @if (session('status'))
                        <div class="ep-sw-alert ep-sw-alert--ok" role="status">{{ session('status') }}</div>
                    @endif

                    @if ($loginErrors->any())
                        <div class="ep-sw-alert" role="alert">
                            <strong>Connexion impossible.</strong> Vérifiez les informations saisies puis réessayez.
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}" class="ep-sw-form" x-ref="loginForm" @submit="loading = true">
                        @csrf

                        <x-auth-field name="email" id="login_email" type="email" placeholder="Adresse e-mail" icon="mail"
                                      autocomplete="username" :value="$old('email', 'login')"
                                      :error="$loginErrors->first('email')" required :autofocus="$mode === 'login'" />

                        <x-auth-field name="password" id="login_password" type="password" placeholder="Mot de passe" icon="lock"
                                      autocomplete="current-password" :password="true"
                                      :error="$loginErrors->first('password')" required />

                        <div class="ep-sw-options">
                            <label class="ep-sw-remember" for="remember_me">
                                <input id="remember_me" type="checkbox" name="remember">
                                <span>Se souvenir de moi</span>
                            </label>

                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="ep-sw-link">Mot de passe oublié ?</a>
                            @endif
                        </div>

                        <button type="submit" class="ep-sw-button" :disabled="loading">
                            <span>Se connecter</span>
                            <svg class="ep-sw-ico" aria-hidden="true"><use href="#i-arrow"/></svg>
                        </button>
                    </form>

                    <div class="ep-sw-divider"><span>PAS ENCORE MEMBRE ?</span></div>

                    <p class="ep-sw-switch">
                        Vous n'avez pas encore de compte ?
                        <a href="{{ route('register') }}" @click.prevent="go('register')">Créer un compte</a>
                    </p>
                </section>

            </div>
        </section>

        <p class="ep-sw-copy">© {{ date('Y') }} EventPredict · Billetterie &amp; prédiction événementielle</p>
    </div>
</div>

</body>
</html>