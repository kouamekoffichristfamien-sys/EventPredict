@props(['title' => 'Authentification'])

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#2e1065">

    <title>{{ $title }} | EventPredict</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700;12..96,800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-display { font-family: 'Bricolage Grotesque', 'Plus Jakarta Sans', sans-serif; letter-spacing: -.025em; }
        [x-cloak] { display: none !important; }

        :focus-visible { outline: 3px solid rgba(147, 51, 234, .45); outline-offset: 2px; }

        .auth-background {
            background:
                radial-gradient(circle at 8% 8%, rgba(192, 132, 252, .30), transparent 32%),
                radial-gradient(circle at 92% 90%, rgba(232, 121, 249, .22), transparent 34%),
                #f7f4ff;
        }

        .auth-panel {
            background:
                radial-gradient(circle at 15% 0%, rgba(232, 121, 249, .38), transparent 45%),
                radial-gradient(circle at 100% 100%, rgba(124, 58, 237, .55), transparent 52%),
                linear-gradient(160deg, #2e1065 0%, #4c1d95 52%, #701a75 100%);
        }

        /* Grain léger pour donner de la matière au panneau */
        .auth-panel::after {
            content: '';
            position: absolute;
            inset: 0;
            opacity: .16;
            mix-blend-mode: overlay;
            pointer-events: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='160' height='160'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.8' numOctaves='2' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
        }

        /* ---------- Billet illustratif ---------- */
        .tk-wrap {
            filter: drop-shadow(0 30px 38px rgba(24, 0, 60, .45));
            transform: rotate(-3deg);
            animation: tk-in .9s cubic-bezier(.2, .8, .2, 1) both;
        }

        .tk-top {
            border-radius: 24px 24px 0 0;
            -webkit-mask:
                radial-gradient(circle 12px at 0 100%, #0000 98%, #000) left / 51% 100% no-repeat,
                radial-gradient(circle 12px at 100% 100%, #0000 98%, #000) right / 51% 100% no-repeat;
            mask:
                radial-gradient(circle 12px at 0 100%, #0000 98%, #000) left / 51% 100% no-repeat,
                radial-gradient(circle 12px at 100% 100%, #0000 98%, #000) right / 51% 100% no-repeat;
        }

        .tk-stub {
            border-radius: 0 0 24px 24px;
            -webkit-mask:
                radial-gradient(circle 12px at 0 0, #0000 98%, #000) left / 51% 100% no-repeat,
                radial-gradient(circle 12px at 100% 0, #0000 98%, #000) right / 51% 100% no-repeat;
            mask:
                radial-gradient(circle 12px at 0 0, #0000 98%, #000) left / 51% 100% no-repeat,
                radial-gradient(circle 12px at 100% 0, #0000 98%, #000) right / 51% 100% no-repeat;
        }

        .tk-line {
            stroke-dasharray: 260;
            stroke-dashoffset: 260;
            animation: tk-draw 1.5s .55s ease-out forwards;
        }

        @keyframes tk-in {
            from { opacity: 0; transform: translateY(26px) rotate(-9deg); }
            to   { opacity: 1; transform: translateY(0) rotate(-3deg); }
        }

        @keyframes tk-draw { to { stroke-dashoffset: 0; } }

        @media (prefers-reduced-motion: reduce) {
            .tk-wrap { animation: none; }
            .tk-line { animation: none; stroke-dashoffset: 0; }
        }
    </style>
</head>

<body class="auth-background min-h-screen antialiased text-slate-800">

    <main class="flex min-h-screen items-center justify-center p-3 sm:p-6 lg:p-8">

        <div class="grid min-h-[720px] w-full max-w-6xl overflow-hidden rounded-[32px] bg-white shadow-2xl shadow-purple-950/15 ring-1 ring-purple-100 lg:grid-cols-[1.08fr_1fr]">

            {{-- ============ Panneau de présentation ============ --}}
            <section class="auth-panel relative hidden flex-col justify-between gap-10 overflow-hidden p-10 text-white lg:flex xl:p-14">

                <div class="relative z-10">

                    <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white text-purple-800 shadow-xl shadow-purple-950/30">
                            <i class="fa-solid fa-ticket text-xl"></i>
                        </span>
                        <span class="font-display text-2xl font-extrabold">EventPredict</span>
                    </a>

                    <h1 class="font-display mt-14 max-w-md text-4xl font-extrabold leading-[1.08] xl:text-[3.1rem]">
                        Chaque événement mérite une longueur d’avance.
                    </h1>

                    <p class="mt-5 max-w-sm text-base leading-7 text-purple-100/90">
                        Découvrez, réservez et gérez vos billets. Nous anticipons l’affluence pour vous.
                    </p>

                    <ul class="mt-7 flex flex-wrap gap-2.5 text-sm font-semibold">
                        <li class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3.5 py-2 ring-1 ring-white/15">
                            <i class="fa-solid fa-qrcode text-purple-200"></i> Billets en QR code
                        </li>
                        <li class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3.5 py-2 ring-1 ring-white/15">
                            <i class="fa-solid fa-shield-halved text-purple-200"></i> Contrôle à l’entrée
                        </li>
                        <li class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3.5 py-2 ring-1 ring-white/15">
                            <i class="fa-solid fa-brain text-purple-200"></i> Prédictions d’affluence
                        </li>
                    </ul>
                </div>


                {{-- Billet illustratif --}}
                <div class="relative z-10 mx-auto w-full max-w-[340px] pb-4">
                    <div class="tk-wrap">

                        <div class="tk-top bg-white p-6 text-slate-800">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <p class="text-xs font-semibold text-slate-400">Billet d’accès</p>
                                    <p class="font-display mt-1 text-xl font-extrabold leading-tight text-purple-950">
                                        Votre prochain événement
                                    </p>
                                </div>
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-purple-600 to-fuchsia-600 text-white">
                                    <i class="fa-solid fa-ticket"></i>
                                </span>
                            </div>

                            <div class="mt-5 rounded-2xl bg-purple-50 p-4">
                                <div class="flex items-center justify-between">
                                    <p class="text-xs font-bold text-purple-900">Affluence prévue</p>
                                    <span class="rounded-full bg-emerald-100 px-2 py-0.5 text-[11px] font-bold text-emerald-700">+18 %</span>
                                </div>

                                <svg viewBox="0 0 220 60" class="mt-2 h-14 w-full" fill="none" aria-hidden="true">
                                    <defs>
                                        <linearGradient id="tkFill" x1="0" y1="0" x2="0" y2="1">
                                            <stop offset="0" stop-color="#a855f7" stop-opacity=".28"/>
                                            <stop offset="1" stop-color="#a855f7" stop-opacity="0"/>
                                        </linearGradient>
                                    </defs>
                                    <path d="M0 48 C25 44 40 30 62 34 S100 52 124 30 S170 8 220 12 V60 H0 Z" fill="url(#tkFill)"/>
                                    <path class="tk-line" pathLength="260" d="M0 48 C25 44 40 30 62 34 S100 52 124 30 S170 8 220 12"
                                          stroke="#9333ea" stroke-width="3" stroke-linecap="round"/>
                                </svg>
                            </div>
                        </div>

                        <div class="border-t-2 border-dashed border-purple-200 bg-white"></div>

                        <div class="tk-stub flex items-center justify-between gap-4 bg-white px-6 pb-5 pt-5">
                            <div>
                                <p class="text-xs font-semibold text-slate-400">Entrée validée par scan</p>
                                <p class="mt-1 font-mono text-sm font-bold tracking-wider text-purple-950">EP-{{ date('Y') }}-0001</p>
                                <p class="mt-2 text-[11px] text-slate-400">Aperçu illustratif</p>
                            </div>

                            <div class="grid grid-cols-7 gap-[2px] rounded-lg bg-white p-1.5 ring-1 ring-purple-100" aria-hidden="true">
                                @for($i = 0; $i < 49; $i++)
                                    <span class="h-[7px] w-[7px] rounded-[1px] {{ in_array(($i * 7 + intdiv($i, 7) * 3) % 5, [0, 1, 3]) ? 'bg-purple-950' : 'bg-purple-950/10' }}"></span>
                                @endfor
                            </div>
                        </div>

                    </div>
                </div>


                <p class="relative z-10 text-xs text-purple-200/80">© {{ date('Y') }} EventPredict</p>

            </section>


            {{-- ============ Formulaire ============ --}}
            <section class="relative flex flex-col justify-center px-6 py-10 sm:px-12 xl:px-16">

                <div class="pointer-events-none absolute -right-24 -top-24 h-64 w-64 rounded-full bg-purple-100/70 blur-3xl"></div>

                <div class="relative mx-auto w-full max-w-md">

                    {{-- Logo mobile --}}
                    <div class="mb-9 flex justify-center lg:hidden">
                        <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                            <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-purple-600 to-fuchsia-600 text-white shadow-lg shadow-purple-200">
                                <i class="fa-solid fa-ticket text-lg"></i>
                            </span>
                            <span class="font-display text-2xl font-extrabold text-slate-900">
                                Event<span class="text-purple-700">Predict</span>
                            </span>
                        </a>
                    </div>

                    <div class="mb-8">
                        <span class="inline-flex items-center gap-2 rounded-full bg-purple-50 px-3 py-1.5 text-xs font-bold text-purple-700 ring-1 ring-purple-100">
                            <i class="fa-solid fa-lock text-[11px]"></i>
                            Connexion sécurisée
                        </span>

                        <h2 class="font-display mt-5 text-3xl font-extrabold text-slate-900 sm:text-[2.1rem]">
                            {{ $title }}
                        </h2>

                        <p class="mt-2 text-sm leading-6 text-slate-500">
                            Accédez à votre espace pour réserver, suivre vos billets et gérer vos événements.
                        </p>
                    </div>

                    {{ $slot }}

                    <div class="mt-9 border-t border-slate-100 pt-6 text-center">
                        <a href="{{ route('home') }}"
                           class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 transition hover:text-purple-700">
                            <i class="fa-solid fa-arrow-left text-xs"></i>
                            Retour à l’accueil
                        </a>
                    </div>

                </div>

            </section>

        </div>

    </main>

</body>
</html>