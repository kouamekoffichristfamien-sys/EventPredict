
@props(['title' => 'Authentification'])

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title }} — EventPredict</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="ep-auth-body">

    <div class="ep-auth-layout">

        {{-- PANNEAU VISUEL --}}
        <aside class="ep-auth-visual">

            <div class="ep-visual-overlay"></div>

            <div class="ep-visual-content">

                <a href="{{ route('home') }}" class="ep-visual-brand">
                    <span class="ep-visual-logo">E.</span>

                    <span>
                        <strong>EventPredict</strong>
                        <small>La billetterie intelligente</small>
                    </span>
                </a>

                <div class="ep-visual-message">
                    <span class="ep-visual-tag">
                        VIVEZ L'EXCEPTIONNEL
                    </span>

                    <h1>
                        Vivez des moments
                        <span>inoubliables.</span>
                    </h1>

                    <p>
                        Découvrez les événements qui vous ressemblent,
                        réservez vos billets et profitez de chaque instant.
                    </p>

                    <div class="ep-visual-features">

                        <div class="ep-feature">
                            <span class="ep-feature-icon">
                                <i class="fa-solid fa-shield-halved"></i>
                            </span>
                            <span>
                                <strong>Billets sécurisés</strong>
                                <small>Réservation en toute confiance</small>
                            </span>
                        </div>

                        <div class="ep-feature">
                            <span class="ep-feature-icon">
                                <i class="fa-solid fa-chart-line"></i>
                            </span>
                            <span>
                                <strong>Intelligence artificielle</strong>
                                <small>Des prédictions intelligentes</small>
                            </span>
                        </div>

                        <div class="ep-feature">
                            <span class="ep-feature-icon">
                                <i class="fa-solid fa-ticket"></i>
                            </span>
                            <span>
                                <strong>Accès simplifié</strong>
                                <small>Vos billets toujours disponibles</small>
                            </span>
                        </div>

                    </div>
                </div>

                <div class="ep-visual-footer">
                    <span>EVENTPREDICT</span>
                    <span>Réservez · Participez · Profitez</span>
                </div>

            </div>
        </aside>


        {{-- PANNEAU FORMULAIRE --}}
        <main class="ep-auth-main">

            <div class="ep-auth-mobile-brand">
                <span class="ep-visual-logo">E.</span>
                <strong>EventPredict</strong>
            </div>

            <div class="ep-auth-card">

                <div class="ep-auth-tabs">

                    <a href="{{ route('login') }}"
                       class="{{ request()->routeIs('login') ? 'active' : '' }}">
                        <i class="fa-solid fa-right-to-bracket"></i>
                        Connexion
                    </a>

                    <a href="{{ route('register') }}"
                       class="{{ request()->routeIs('register') ? 'active' : '' }}">
                        <i class="fa-solid fa-user-plus"></i>
                        Inscription
                    </a>

                </div>

                {{ $slot }}

            </div>

            <p class="ep-auth-copyright">
                © {{ date('Y') }} EventPredict.
                Tous droits réservés.
            </p>

        </main>

    </div>

</body>
</html>
