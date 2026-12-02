{{-- À inclure dans resources/views/dashboard.blade.php :
     @if($totauxOrganisateur) @include('dashboard._organisateur') @endif --}}
<div class="mt-8">
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-2xl border bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Événements gérés</p>
            <p class="mt-1 text-2xl font-bold">{{ $totauxOrganisateur['evenements'] }}</p>
        </div>
        <div class="rounded-2xl border bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Billets vendus</p>
            <p class="mt-1 text-2xl font-bold">{{ number_format($totauxOrganisateur['billets_vendus'], 0, ',', ' ') }}</p>
        </div>
        <div class="rounded-2xl border bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Billets encore disponibles</p>
            <p class="mt-1 text-2xl font-bold">{{ number_format($totauxOrganisateur['billets_disponibles'], 0, ',', ' ') }}</p>
        </div>
        <div class="rounded-2xl border bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Ventes confirmées</p>
            <p class="mt-1 text-2xl font-bold">{{ number_format($totauxOrganisateur['montant_ventes_fcfa'], 0, ',', ' ') }} FCFA</p>
        </div>
    </div>

    <div class="mt-6 overflow-x-auto rounded-2xl border bg-white shadow-sm">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-left text-gray-600">
                <tr>
                    <th class="px-4 py-3">Événement</th>
                    <th class="px-4 py-3">Statut</th>
                    <th class="px-4 py-3">Vendus (constaté)</th>
                    <th class="px-4 py-3">Réservés</th>
                    <th class="px-4 py-3">Disponibles</th>
                    <th class="px-4 py-3">Ventes (FCFA)</th>
                    <th class="px-4 py-3">Prédiction IA (estimation)</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($statsEvenements as $s)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $s['evenement']->titre }}</td>
                        <td class="px-4 py-3">{{ $s['evenement']->statut }}</td>
                        <td class="px-4 py-3">{{ $s['billets_vendus'] }} / {{ $s['evenement']->capacite }}</td>
                        <td class="px-4 py-3">{{ $s['billets_reserves'] }}</td>
                        <td class="px-4 py-3">{{ $s['billets_disponibles'] }}</td>
                        <td class="px-4 py-3">{{ number_format($s['montant_ventes_fcfa'], 0, ',', ' ') }}</td>
                        <td class="px-4 py-3">
                            @if($s['prediction'])
                                <span class="font-semibold">≈ {{ $s['prediction']->nombre_estime }} billets</span>
                                <span class="block text-xs text-gray-500">
                                    {{ $s['prediction']->modele_utilise }}
                                    @if($s['prediction']->version_modele) v{{ $s['prediction']->version_modele }} @endif
                                    · {{ $s['prediction']->date_prediction->format('d/m/Y H:i') }}
                                </span>
                            @else
                                <span class="text-gray-400">Aucune prédiction</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">Aucun événement.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <p class="mt-2 text-xs text-gray-500">
        Les ventes constatées proviennent des paiements confirmés ; les prédictions IA sont des estimations et non des garanties.
    </p>
</div>
