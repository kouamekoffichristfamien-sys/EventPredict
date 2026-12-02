@php
    $user = Auth::user();

    $isAdmin = $user->roles->contains('libelle_role', 'administrateur');
    $isOrganizer = $user->roles->contains('libelle_role', 'organisateur');
    $isClient = $user->roles->contains('libelle_role', 'client');
    $isAgent = $user->roles->contains('libelle_role', 'agent_controle');
@endphp

<div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">

    <a href="{{ route('evenements.index') }}"
       class="rounded-2xl border bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
        <i class="fa-solid fa-calendar-days text-2xl text-purple-600"></i>
        <h3 class="mt-4 font-bold text-gray-900">Événements</h3>
        <p class="mt-1 text-sm text-gray-500">Consulter les événements.</p>
    </a>

    @if($isAdmin || $isOrganizer)
        <a href="{{ route('categories-billets.index') }}"
           class="rounded-2xl border bg-white p-6 shadow-sm transition hover:shadow-md">
            <i class="fa-solid fa-ticket text-2xl text-fuchsia-600"></i>
            <h3 class="mt-4 font-bold text-gray-900">Catégories de billets</h3>
            <p class="mt-1 text-sm text-gray-500">Gérer les catégories de billets.</p>
        </a>

        <a href="{{ route('predictions.index') }}"
           class="rounded-2xl border bg-white p-6 shadow-sm transition hover:shadow-md">
            <i class="fa-solid fa-chart-line text-2xl text-purple-600"></i>
            <h3 class="mt-4 font-bold text-gray-900">Prédictions IA</h3>
            <p class="mt-1 text-sm text-gray-500">Consulter les prévisions.</p>
        </a>
    @endif

    @if($isAdmin || $isOrganizer)
        <a href="{{ route('commandes.index') }}"
           class="rounded-2xl border bg-white p-6 shadow-sm transition hover:shadow-md">
            <i class="fa-solid fa-cart-shopping text-2xl text-green-600"></i>
            <h3 class="mt-4 font-bold text-gray-900">Commandes</h3>
            <p class="mt-1 text-sm text-gray-500">Consulter les commandes.</p>
        </a>
    @elseif($isClient)
        <a href="{{ route('mes-commandes.index') }}"
           class="rounded-2xl border bg-white p-6 shadow-sm transition hover:shadow-md">
            <i class="fa-solid fa-cart-shopping text-2xl text-green-600"></i>
            <h3 class="mt-4 font-bold text-gray-900">Mes commandes</h3>
            <p class="mt-1 text-sm text-gray-500">Retrouver vos achats.</p>
        </a>
    @endif

    <a href="{{ route('billets.index') }}"
       class="rounded-2xl border bg-white p-6 shadow-sm transition hover:shadow-md">
        <i class="fa-solid fa-qrcode text-2xl text-orange-600"></i>
        <h3 class="mt-4 font-bold text-gray-900">Billets</h3>
        <p class="mt-1 text-sm text-gray-500">Consulter les billets accessibles.</p>
    </a>

    @if($isAdmin || $isAgent)
        <a href="{{ route('controles-billets.index') }}"
           class="rounded-2xl border bg-white p-6 shadow-sm transition hover:shadow-md">
            <i class="fa-solid fa-barcode text-2xl text-red-600"></i>
            <h3 class="mt-4 font-bold text-gray-900">Contrôle des billets</h3>
            <p class="mt-1 text-sm text-gray-500">Accéder au contrôle des billets.</p>
        </a>
    @endif

    @if($isAdmin)
        <a href="{{ route('utilisateurs.index') }}"
           class="rounded-2xl border bg-white p-6 shadow-sm transition hover:shadow-md">
            <i class="fa-solid fa-users text-2xl text-slate-600"></i>
            <h3 class="mt-4 font-bold text-gray-900">Utilisateurs</h3>
            <p class="mt-1 text-sm text-gray-500">Administrer les comptes.</p>
        </a>

        <a href="{{ route('journal-audit.index') }}"
           class="rounded-2xl border bg-white p-6 shadow-sm transition hover:shadow-md">
            <i class="fa-solid fa-clipboard-list text-2xl text-slate-600"></i>
            <h3 class="mt-4 font-bold text-gray-900">Journal d'audit</h3>
            <p class="mt-1 text-sm text-gray-500">Consulter les opérations enregistrées.</p>
        </a>
    @endif

</div>