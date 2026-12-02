@php
    $user = Auth::user();
    $user->loadMissing('roles');

    $isAdmin = $user->roles->contains('libelle_role', 'administrateur');
    $isOrganizer = $user->roles->contains('libelle_role', 'organisateur');
    $isClient = $user->roles->contains('libelle_role', 'client');
    $isAgent = $user->roles->contains('libelle_role', 'agent_controle');

    $canManage = $isAdmin || $isOrganizer;

    $billetsRoute = $isClient ? 'mes-billets.index' : 'billets.index';

    $roleLabel = match (true) {
        $isAdmin => 'Administrateur',
        $isOrganizer => 'Organisateur',
        $isAgent => 'Agent de contrôle',
        $isClient => 'Client',
        default => 'Utilisateur',
    };

    $roleColor = match (true) {
        $isAdmin => 'bg-purple-100 text-purple-700',
        $isOrganizer => 'bg-blue-100 text-blue-700',
        $isAgent => 'bg-amber-100 text-amber-700',
        $isClient => 'bg-emerald-100 text-emerald-700',
        default => 'bg-slate-100 text-slate-700',
    };

    $initial = strtoupper(mb_substr($user->prenom ?? $user->nom ?? 'U', 0, 1));

    // Liens principaux : une seule définition pour le bureau et le mobile.
    $links = [
        ['route' => 'dashboard', 'match' => ['dashboard'], 'icon' => 'fa-solid fa-chart-pie', 'label' => 'Tableau de bord', 'mobile' => 'Tableau de bord', 'show' => true],
        ['route' => 'evenements.index', 'match' => ['evenements.*'], 'icon' => 'fa-regular fa-calendar-days', 'label' => 'Événements', 'mobile' => 'Événements', 'show' => true],
        ['route' => 'categories-billets.index', 'match' => ['categories-billets.*'], 'icon' => 'fa-solid fa-tags', 'label' => 'Catégories', 'mobile' => 'Catégories de billets', 'show' => $canManage],
        ['route' => 'commandes.index', 'match' => ['commandes.*'], 'icon' => 'fa-solid fa-bag-shopping', 'label' => 'Commandes', 'mobile' => 'Commandes', 'show' => $canManage],
        ['route' => 'mes-commandes.index', 'match' => ['mes-commandes.*'], 'icon' => 'fa-solid fa-bag-shopping', 'label' => 'Mes commandes', 'mobile' => 'Mes commandes', 'show' => !$canManage && $isClient],
        ['route' => $billetsRoute, 'match' => ['billets.*', 'mes-billets.*'], 'icon' => 'fa-solid fa-ticket', 'label' => $isClient ? 'Mes billets' : 'Billets', 'mobile' => $isClient ? 'Mes billets' : 'Billets', 'show' => true],
        ['route' => 'predictions.index', 'match' => ['predictions.*'], 'icon' => 'fa-solid fa-brain', 'label' => 'IA', 'mobile' => 'Prédictions IA', 'show' => $canManage],
        ['route' => 'controles-billets.index', 'match' => ['controles-billets.*'], 'icon' => 'fa-solid fa-qrcode', 'label' => 'Contrôle', 'mobile' => 'Contrôle des billets', 'show' => $isAdmin || $isAgent],
    ];

    $adminLinks = [
        ['route' => 'utilisateurs.index', 'match' => 'utilisateurs.*', 'icon' => 'fa-solid fa-users', 'label' => 'Utilisateurs', 'desc' => 'Comptes et statuts'],
        ['route' => 'roles.index', 'match' => 'roles.*', 'icon' => 'fa-solid fa-user-shield', 'label' => 'Rôles', 'desc' => 'Profils et permissions'],
        ['route' => 'utilisateur-roles.index', 'match' => 'utilisateur-roles.*', 'icon' => 'fa-solid fa-users-gear', 'label' => 'Attribution des rôles', 'desc' => 'Rôles de chaque utilisateur'],
        ['route' => 'affectations-agents.index', 'match' => 'affectations-agents.*', 'icon' => 'fa-solid fa-user-check', 'label' => 'Affectations des agents', 'desc' => 'Agents et événements'],
        ['route' => 'paiements.index', 'match' => 'paiements.*', 'icon' => 'fa-solid fa-wallet', 'label' => 'Paiements', 'desc' => 'Suivi des transactions'],
        ['route' => 'journal-audit.index', 'match' => 'journal-audit.*', 'icon' => 'fa-solid fa-clock-rotate-left', 'label' => 'Journal d’audit', 'desc' => 'Historique des actions'],
    ];

    $adminActive = request()->routeIs(...collect($adminLinks)->pluck('match')->all());
@endphp

<nav x-data="{ mobileOpen: false, adminOpen: false, profileOpen: false, scrolled: false }"
     @scroll.window="scrolled = window.scrollY > 8"
     @keydown.escape.window="mobileOpen = false; adminOpen = false; profileOpen = false"
     class="sticky top-0 z-50">

    {{-- Filet de couleur --}}
    <div class="h-[3px] bg-gradient-to-r from-purple-700 via-fuchsia-500 to-purple-700"></div>

    <div class="border-b border-purple-100/70 backdrop-blur-xl transition-all duration-300"
         :class="scrolled ? 'bg-white/90 shadow-[0_12px_30px_-18px_rgba(88,28,135,.45)]' : 'bg-white/75'">

        <div class="mx-auto max-w-[1600px] px-4 sm:px-6 lg:px-8">

            <div class="flex h-[72px] items-center justify-between gap-5">

                {{-- Logo --}}
                <a href="{{ route('dashboard') }}" class="group flex shrink-0 items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-purple-600 via-purple-700 to-fuchsia-600 text-white shadow-lg shadow-purple-300/50 transition duration-300 group-hover:-rotate-6 group-hover:scale-105">
                        <i class="fa-solid fa-ticket text-lg"></i>
                    </span>

                    <span class="leading-tight">
                        <span class="font-display block text-xl font-extrabold text-slate-900">
                            Event<span class="bg-gradient-to-r from-purple-700 to-fuchsia-600 bg-clip-text text-transparent">Predict</span>
                        </span>
                        <span class="hidden text-[11px] font-medium text-slate-400 sm:block">Billetterie intelligente</span>
                    </span>
                </a>


                {{-- Navigation desktop --}}
                <div class="hidden h-full items-center xl:flex">

                    @foreach($links as $link)
                        @if($link['show'])
                            @php $active = request()->routeIs(...$link['match']); @endphp

                            <a href="{{ route($link['route']) }}"
                               @if($active) aria-current="page" @endif
                               class="group relative flex h-full items-center gap-2 px-3 text-[13px] font-semibold transition-colors {{ $active ? 'text-purple-800' : 'text-slate-500 hover:text-purple-700' }}">

                                <i class="{{ $link['icon'] }} text-[13px] transition-transform group-hover:-translate-y-0.5"></i>
                                {{ $link['label'] }}

                                <span class="absolute inset-x-3 bottom-0 h-[3px] origin-center rounded-t-full bg-gradient-to-r from-purple-600 to-fuchsia-500 transition-transform duration-300 {{ $active ? 'scale-x-100' : 'scale-x-0 group-hover:scale-x-50' }}"></span>
                            </a>
                        @endif
                    @endforeach


                    {{-- Administration --}}
                    @if($isAdmin)
                        <div class="relative h-full" @click.outside="adminOpen = false">

                            <button type="button"
                                    @click="adminOpen = !adminOpen; profileOpen = false"
                                    :aria-expanded="adminOpen"
                                    class="group relative flex h-full items-center gap-2 px-3 text-[13px] font-semibold transition-colors {{ $adminActive ? 'text-purple-800' : 'text-slate-500 hover:text-purple-700' }}">

                                <i class="fa-solid fa-shield-halved text-[13px]"></i>
                                Administration
                                <i class="fa-solid fa-chevron-down text-[9px] transition-transform duration-200" :class="adminOpen ? 'rotate-180' : ''"></i>

                                <span class="absolute inset-x-3 bottom-0 h-[3px] rounded-t-full bg-gradient-to-r from-purple-600 to-fuchsia-500 transition-transform duration-300 {{ $adminActive ? 'scale-x-100' : 'scale-x-0 group-hover:scale-x-50' }}"></span>
                            </button>

                            <div x-cloak x-show="adminOpen"
                                 x-transition:enter="transition duration-150 ease-out"
                                 x-transition:enter-start="opacity-0 -translate-y-2 scale-95"
                                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                                 x-transition:leave="transition duration-100 ease-in"
                                 x-transition:leave-start="opacity-100 scale-100"
                                 x-transition:leave-end="opacity-0 scale-95"
                                 class="absolute right-0 top-full mt-1 w-[22rem] origin-top-right rounded-3xl border border-purple-100 bg-white p-2.5 shadow-2xl shadow-purple-900/15">

                                <p class="px-3 pb-2 pt-2 text-sm font-bold text-slate-800">Gestion de la plateforme</p>

                                @foreach($adminLinks as $item)
                                    <a href="{{ route($item['route']) }}"
                                       class="group flex items-center gap-3 rounded-2xl px-3 py-2.5 transition hover:bg-purple-50">
                                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-purple-100 text-purple-600 transition group-hover:bg-gradient-to-br group-hover:from-purple-600 group-hover:to-fuchsia-600 group-hover:text-white">
                                            <i class="{{ $item['icon'] }}"></i>
                                        </span>
                                        <span class="min-w-0">
                                            <span class="block text-sm font-semibold text-slate-800">{{ $item['label'] }}</span>
                                            <span class="block text-xs text-slate-400">{{ $item['desc'] }}</span>
                                        </span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>


                {{-- Profil desktop --}}
                <div class="hidden items-center gap-3 xl:flex">

                    <div class="h-8 border-l border-slate-200"></div>

                    <div class="relative" @click.outside="profileOpen = false">

                        <button type="button"
                                @click="profileOpen = !profileOpen; adminOpen = false"
                                :aria-expanded="profileOpen"
                                class="flex items-center gap-3 rounded-2xl p-1.5 pr-3 transition hover:bg-purple-50">

                            <span class="relative flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-purple-600 to-fuchsia-600 text-sm font-extrabold text-white shadow-md shadow-purple-300/50">
                                {{ $initial }}
                                <span class="absolute -bottom-0.5 -right-0.5 h-3 w-3 rounded-full border-2 border-white bg-emerald-400"></span>
                            </span>

                            <span class="text-left leading-tight">
                                <span class="block max-w-[130px] truncate text-sm font-bold text-slate-800">{{ $user->prenom }} {{ $user->nom }}</span>
                                <span class="mt-0.5 inline-flex rounded-full px-2 py-0.5 text-[10px] font-bold {{ $roleColor }}">{{ $roleLabel }}</span>
                            </span>

                            <i class="fa-solid fa-chevron-down text-[10px] text-slate-400 transition-transform duration-200" :class="profileOpen ? 'rotate-180' : ''"></i>
                        </button>

                        <div x-cloak x-show="profileOpen"
                             x-transition:enter="transition duration-150 ease-out"
                             x-transition:enter-start="opacity-0 -translate-y-2 scale-95"
                             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                             x-transition:leave="transition duration-100 ease-in"
                             x-transition:leave-start="opacity-100 scale-100"
                             x-transition:leave-end="opacity-0 scale-95"
                             class="absolute right-0 top-full mt-2 w-72 origin-top-right rounded-3xl border border-purple-100 bg-white p-2.5 shadow-2xl shadow-purple-900/15">

                            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-purple-700 to-fuchsia-700 p-4 text-white">
                                <div class="pointer-events-none absolute -right-8 -top-8 h-24 w-24 rounded-full bg-white/10"></div>
                                <p class="relative text-sm font-extrabold">{{ $user->prenom }} {{ $user->nom }}</p>
                                <p class="relative mt-0.5 truncate text-xs text-purple-100">{{ $user->email }}</p>
                                <span class="relative mt-3 inline-flex rounded-full bg-white/15 px-2.5 py-1 text-[11px] font-bold">{{ $roleLabel }}</span>
                            </div>

                            <a href="{{ route('profile.edit') }}"
                               class="mt-2 flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold text-slate-600 transition hover:bg-purple-50 hover:text-purple-700">
                                <i class="fa-regular fa-user w-5 text-purple-500"></i>
                                Mon profil
                            </a>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        class="flex w-full items-center gap-3 rounded-xl px-3 py-3 text-left text-sm font-semibold text-rose-600 transition hover:bg-rose-50">
                                    <i class="fa-solid fa-arrow-right-from-bracket w-5"></i>
                                    Déconnexion
                                </button>
                            </form>
                        </div>
                    </div>
                </div>


                {{-- Bouton mobile --}}
                <button type="button"
                        @click="mobileOpen = !mobileOpen"
                        :aria-expanded="mobileOpen"
                        class="flex h-11 w-11 items-center justify-center rounded-xl border border-purple-100 bg-white text-slate-700 shadow-sm transition hover:border-purple-200 hover:bg-purple-50 hover:text-purple-700 xl:hidden"
                        aria-label="Ouvrir le menu">
                    <i class="fa-solid text-lg" :class="mobileOpen ? 'fa-xmark' : 'fa-bars'"></i>
                </button>

            </div>
        </div>


        {{-- Menu mobile --}}
        <div x-cloak x-show="mobileOpen"
             x-transition:enter="transition duration-200 ease-out"
             x-transition:enter-start="opacity-0 -translate-y-3"
             x-transition:enter-end="opacity-100 translate-y-0"
             class="max-h-[calc(100vh-75px)] overflow-y-auto border-t border-purple-100 bg-white xl:hidden">

            <div class="mx-auto max-w-3xl space-y-1 px-4 py-5 sm:px-6">

                <div class="relative mb-4 flex items-center gap-3 overflow-hidden rounded-2xl bg-gradient-to-br from-purple-700 to-fuchsia-700 p-4 text-white">
                    <div class="pointer-events-none absolute -right-8 -top-8 h-24 w-24 rounded-full bg-white/10"></div>

                    <span class="relative flex h-12 w-12 items-center justify-center rounded-xl bg-white/20 text-lg font-extrabold">{{ $initial }}</span>

                    <div class="relative min-w-0">
                        <p class="truncate text-sm font-extrabold">{{ $user->prenom }} {{ $user->nom }}</p>
                        <p class="mt-0.5 text-xs font-semibold text-purple-100">{{ $roleLabel }}</p>
                    </div>
                </div>

                @foreach($links as $link)
                    @if($link['show'])
                        @php $active = request()->routeIs(...$link['match']); @endphp
                        <a href="{{ route($link['route']) }}"
                           class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition {{ $active ? 'bg-purple-50 text-purple-700' : 'text-slate-600 hover:bg-slate-50' }}">
                            <i class="{{ $link['icon'] }} w-5 {{ $active ? 'text-purple-600' : 'text-slate-400' }}"></i>
                            {{ $link['mobile'] }}
                        </a>
                    @endif
                @endforeach

                @if($isAdmin)
                    <div class="my-3 border-t border-slate-100"></div>
                    <p class="px-4 py-2 text-xs font-bold text-slate-400">Administration</p>

                    @foreach($adminLinks as $item)
                        @php $active = request()->routeIs($item['match']); @endphp
                        <a href="{{ route($item['route']) }}"
                           class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition {{ $active ? 'bg-purple-50 text-purple-700' : 'text-slate-600 hover:bg-slate-50' }}">
                            <i class="{{ $item['icon'] }} w-5 text-purple-500"></i>
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                @endif

                <div class="my-3 border-t border-slate-100"></div>

                <a href="{{ route('profile.edit') }}"
                   class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                    <i class="fa-regular fa-user w-5 text-slate-400"></i>
                    Mon profil
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="flex w-full items-center gap-3 rounded-xl px-4 py-3 text-left text-sm font-semibold text-rose-600 transition hover:bg-rose-50">
                        <i class="fa-solid fa-arrow-right-from-bracket w-5"></i>
                        Déconnexion
                    </button>
                </form>

            </div>
        </div>
    </div>
</nav>