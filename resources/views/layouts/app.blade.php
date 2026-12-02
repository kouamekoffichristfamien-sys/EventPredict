<!DOCTYPE html>
<html lang="fr" class="h-full scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'EventPredict — Billetterie intelligente')</title>

    <meta name="theme-color" content="#4c1d95">
    <meta name="description" content="EventPredict — plateforme intelligente de gestion événementielle et de billetterie.">

    {{-- Tailwind CSS --}}
    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#faf5ff', 100: '#f3e8ff', 200: '#e9d5ff', 300: '#d8b4fe', 400: '#c084fc',
                            500: '#a855f7', 600: '#9333ea', 700: '#7e22ce', 800: '#6b21a8', 900: '#581c87', 950: '#3b0764',
                        }
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                        display: ['Bricolage Grotesque', 'Plus Jakarta Sans', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    {{-- FontAwesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700;12..96,800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        [x-cloak] { display: none !important; }

        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #faf8ff; }
        .font-display { font-family: 'Bricolage Grotesque', 'Plus Jakarta Sans', sans-serif; letter-spacing: -.025em; }

        ::selection { background: #e9d5ff; color: #581c87; }
        :focus-visible { outline: 3px solid rgba(147, 51, 234, .45); outline-offset: 2px; }

        /* Fond : lueurs violettes + fine trame de points */
        .ep-backdrop {
            position: fixed;
            inset: 0;
            z-index: -1;
            pointer-events: none;
            background:
                radial-gradient(circle at 6% 0%, rgba(192, 132, 252, .22), transparent 30%),
                radial-gradient(circle at 100% 40%, rgba(240, 171, 252, .16), transparent 32%),
                radial-gradient(rgba(124, 58, 237, .10) 1px, transparent 1px) 0 0 / 26px 26px,
                #faf8ff;
        }

        .ep-main { min-height: 65vh; }

        /* En-tête de page */
        .ep-header-mesh {
            background:
                radial-gradient(40rem 16rem at 100% -30%, rgba(192, 132, 252, .30), transparent),
                radial-gradient(30rem 14rem at 0% 130%, rgba(240, 171, 252, .22), transparent);
        }

        /* Notifications */
        .ep-toast { animation: epToastIn .45s cubic-bezier(.2, .8, .2, 1) both; }
        @keyframes epToastIn {
            from { opacity: 0; transform: translateX(24px) scale(.97); }
            to   { opacity: 1; transform: translateX(0) scale(1); }
        }
        .ep-toast-bar { transform-origin: left; animation: epToastBar linear forwards; }
        @keyframes epToastBar { from { transform: scaleX(1); } to { transform: scaleX(0); } }

        /* Pied de page : bord de billet déchiré */
        .ep-tear {
            position: absolute;
            inset: 0 0 auto 0;
            height: 14px;
            background: radial-gradient(circle at 50% 0, #faf8ff 7px, transparent 7.5px) 0 0 / 22px 14px repeat-x;
        }

        .ep-footer-link { transition: color .2s ease, transform .2s ease; }
        .ep-footer-link:hover { color: #e9d5ff; transform: translateX(3px); }

        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            .ep-toast, .ep-toast-bar { animation: none; }
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>


<body class="flex min-h-screen flex-col font-sans antialiased text-slate-800">

    <div class="ep-backdrop" aria-hidden="true"></div>


    {{-- ================= NAVIGATION ================= --}}

    @auth

        @include('layouts.navigation')

    @else

        <header class="sticky top-0 z-50 shadow-xl shadow-purple-950/20">

            <div class="h-[3px] bg-gradient-to-r from-purple-500 via-fuchsia-400 to-purple-500"></div>

            <div class="relative overflow-hidden border-b border-white/10 bg-gradient-to-r from-purple-950 via-purple-900 to-fuchsia-950">

                <div class="pointer-events-none absolute -left-10 -top-24 h-52 w-52 rounded-full bg-fuchsia-500/20 blur-3xl"></div>

                <div class="relative mx-auto flex h-[72px] max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">

                    <a href="{{ url('/') }}" class="group flex items-center gap-3">
                        <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/10 text-white ring-1 ring-white/20 transition duration-300 group-hover:-rotate-6 group-hover:bg-white/20">
                            <i class="fa-solid fa-ticket text-lg"></i>
                        </span>
                        <span class="font-display text-xl font-extrabold text-white sm:text-2xl">
                            Event<span class="text-purple-300">Predict</span>
                        </span>
                    </a>

                    <div class="flex items-center gap-2 sm:gap-3">

                        <a href="{{ route('evenements.index') }}"
                           class="hidden rounded-xl px-4 py-2.5 text-sm font-semibold text-purple-100 transition hover:bg-white/10 hover:text-white sm:inline-flex">
                            Événements
                        </a>

                        <a href="{{ route('login') }}"
                           class="rounded-xl px-4 py-2.5 text-sm font-semibold text-purple-100 transition hover:bg-white/10 hover:text-white">
                            Connexion
                        </a>

                        <a href="{{ route('register') }}"
                           class="inline-flex items-center gap-2 rounded-xl bg-white px-4 py-2.5 text-sm font-extrabold text-purple-800 shadow-lg shadow-purple-950/30 transition hover:-translate-y-0.5 hover:bg-purple-50 sm:px-5">
                            <i class="fa-solid fa-user-plus"></i>
                            <span>Inscription</span>
                        </a>

                    </div>

                </div>
            </div>
        </header>

    @endauth



    {{-- ================= EN-TÊTE DE PAGE ================= --}}

    @hasSection('header')

        <header class="ep-header-mesh relative overflow-hidden border-b border-dashed border-purple-200 bg-white/80 backdrop-blur">

            <div class="relative mx-auto flex max-w-7xl flex-col justify-between gap-4 px-4 py-7 sm:px-6 md:flex-row md:items-center lg:px-8">

                @yield('header')

            </div>

        </header>

    @endif



    {{-- ================= NOTIFICATIONS ================= --}}

    @php
        $toastTypes = [
            'success' => [
                'title' => 'Opération réussie',
                'icon' => 'fa-circle-check',
                'box' => 'border-emerald-200 bg-white',
                'chip' => 'bg-emerald-100 text-emerald-600',
                'bar' => 'bg-emerald-500',
                'duration' => 6,
            ],
            'error' => [
                'title' => 'Une erreur est survenue',
                'icon' => 'fa-circle-exclamation',
                'box' => 'border-rose-200 bg-white',
                'chip' => 'bg-rose-100 text-rose-600',
                'bar' => 'bg-rose-500',
                'duration' => 9,
            ],
            'warning' => [
                'title' => 'Attention',
                'icon' => 'fa-triangle-exclamation',
                'box' => 'border-amber-200 bg-white',
                'chip' => 'bg-amber-100 text-amber-600',
                'bar' => 'bg-amber-500',
                'duration' => 8,
            ],
            'info' => [
                'title' => 'Information',
                'icon' => 'fa-circle-info',
                'box' => 'border-blue-200 bg-white',
                'chip' => 'bg-blue-100 text-blue-600',
                'bar' => 'bg-blue-500',
                'duration' => 7,
            ],
        ];
    @endphp

    <div class="pointer-events-none fixed right-4 top-24 z-[60] w-[calc(100%-2rem)] max-w-sm space-y-3 sm:right-6">

        @foreach($toastTypes as $key => $toast)
            @if(session($key))
                <div x-data="{ show: true }"
                     x-init="setTimeout(() => show = false, {{ $toast['duration'] * 1000 }})"
                     x-show="show"
                     x-transition:leave="transition duration-300 ease-in"
                     x-transition:leave-start="opacity-100 translate-x-0"
                     x-transition:leave-end="opacity-0 translate-x-6"
                     role="{{ $key === 'error' ? 'alert' : 'status' }}"
                     class="ep-toast pointer-events-auto relative overflow-hidden rounded-2xl border p-4 pr-11 shadow-2xl shadow-purple-950/10 {{ $toast['box'] }}">

                    <div class="flex items-start gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $toast['chip'] }}">
                            <i class="fa-solid {{ $toast['icon'] }} text-lg"></i>
                        </span>

                        <div class="min-w-0">
                            <p class="text-sm font-extrabold text-slate-900">{{ $toast['title'] }}</p>
                            <p class="mt-0.5 text-sm leading-6 text-slate-600">{{ session($key) }}</p>
                        </div>
                    </div>

                    <button type="button" @click="show = false" aria-label="Fermer"
                            class="absolute right-3 top-3 flex h-7 w-7 items-center justify-center rounded-lg text-slate-400 transition hover:bg-slate-100 hover:text-slate-700">
                        <i class="fa-solid fa-xmark text-sm"></i>
                    </button>

                    <span class="ep-toast-bar absolute inset-x-0 bottom-0 h-1 {{ $toast['bar'] }}"
                          style="animation-duration: {{ $toast['duration'] }}s"></span>
                </div>
            @endif
        @endforeach

    </div>



    {{-- ================= CONTENU PRINCIPAL ================= --}}

    <main class="ep-main flex-grow py-8 sm:py-10">

        <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">

            @yield('content')

            {{ $slot ?? '' }}

        </div>

    </main>



    {{-- ================= PIED DE PAGE ================= --}}

    <footer class="relative mt-16 overflow-hidden bg-gradient-to-b from-purple-950 to-slate-950 text-purple-200/80">

        <div class="ep-tear" aria-hidden="true"></div>

        <span class="font-display pointer-events-none absolute -bottom-6 left-1/2 -translate-x-1/2 select-none whitespace-nowrap text-[clamp(4rem,16vw,12rem)] font-extrabold leading-none text-white/[0.04]"
              aria-hidden="true">EventPredict</span>

        <div class="relative mx-auto max-w-7xl px-4 pb-8 pt-16 sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 gap-10 md:grid-cols-[1.4fr_1fr_1fr]">

                {{-- Identité --}}
                <div>
                    <a href="{{ url('/') }}" class="inline-flex items-center gap-3">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-purple-500 to-fuchsia-600 text-white shadow-lg shadow-fuchsia-900/40">
                            <i class="fa-solid fa-ticket"></i>
                        </span>
                        <span class="font-display text-2xl font-extrabold text-white">
                            Event<span class="text-purple-300">Predict</span>
                        </span>
                    </a>

                    <p class="mt-5 max-w-sm text-sm leading-7">
                        Découvrez les événements, réservez vos billets et anticipez l’affluence grâce aux prédictions.
                    </p>
                </div>


                {{-- Navigation --}}
                <div>
                    <h3 class="text-sm font-bold text-white">Navigation</h3>

                    <div class="mt-5 flex flex-col gap-3 text-sm">
                        <a href="{{ url('/') }}" class="ep-footer-link">Accueil</a>
                        <a href="{{ route('evenements.index') }}" class="ep-footer-link">Événements</a>

                        @guest
                            <a href="{{ route('login') }}" class="ep-footer-link">Connexion</a>
                            <a href="{{ route('register') }}" class="ep-footer-link">Inscription</a>
                        @endguest

                        @auth
                            <a href="{{ route('dashboard') }}" class="ep-footer-link">Tableau de bord</a>
                        @endauth
                    </div>
                </div>


                {{-- Atouts --}}
                <div>
                    <h3 class="text-sm font-bold text-white">Pourquoi EventPredict</h3>

                    <ul class="mt-5 space-y-3 text-sm">
                        <li class="flex items-center gap-3">
                            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-white/5 text-purple-300"><i class="fa-solid fa-qrcode text-sm"></i></span>
                            Billets en QR code
                        </li>
                        <li class="flex items-center gap-3">
                            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-white/5 text-purple-300"><i class="fa-solid fa-shield-halved text-sm"></i></span>
                            Contrôle à l’entrée
                        </li>
                        <li class="flex items-center gap-3">
                            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-white/5 text-purple-300"><i class="fa-solid fa-brain text-sm"></i></span>
                            Prédictions d’affluence
                        </li>
                    </ul>
                </div>

            </div>


            <div class="mt-12 flex flex-col items-center justify-between gap-3 border-t border-white/10 pt-6 text-center sm:flex-row sm:text-left">
                <p class="text-xs text-purple-200/60">© {{ date('Y') }} EventPredict. Tous droits réservés.</p>
                <p class="text-xs text-purple-200/60">Conçu pour une meilleure expérience événementielle.</p>
            </div>

        </div>

    </footer>


    {{-- Retour en haut --}}
    <button type="button"
            x-data="{ show: false }"
            x-cloak
            x-show="show"
            x-transition.opacity
            @scroll.window="show = window.scrollY > 600"
            @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
            aria-label="Retour en haut de la page"
            class="fixed bottom-6 right-6 z-40 flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-purple-600 to-fuchsia-600 text-white shadow-xl shadow-purple-400/40 transition hover:-translate-y-1">
        <i class="fa-solid fa-arrow-up"></i>
    </button>


    @stack('scripts')

</body>
</html>