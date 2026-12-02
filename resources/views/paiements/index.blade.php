
@extends('layouts.app')

@section('title', 'Paiements — EventPredict')

@section('content')
<div class="space-y-7">

    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <p class="mb-2 text-xs font-bold uppercase tracking-widest text-purple-700">
                Administration financière
            </p>
            <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">
                Gestion des paiements
            </h1>
            <p class="mt-2 text-sm text-slate-500">
                Consulte les transactions enregistrées et leur état.
            </p>
        </div>

        <div class="flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-600 shadow-sm">
            <i class="fa-solid fa-receipt text-purple-700"></i>
            {{ $items->total() }} paiement(s)
        </div>
    </div>

    @if(session('success'))
        <div class="flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-800">
            <i class="fa-solid fa-circle-check mt-0.5 text-lg"></i>
            <p class="text-sm font-medium">{{ session('success') }}</p>
        </div>
    @endif

    @if(session('error'))
        <div class="flex items-start gap-3 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-rose-800">
            <i class="fa-solid fa-circle-exclamation mt-0.5 text-lg"></i>
            <p class="text-sm font-medium">{{ session('error') }}</p>
        </div>
    @endif

    {{-- Indicateurs --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Paiements affichés</p>
                    <p class="mt-2 text-3xl font-extrabold text-slate-900">
                        {{ $items->count() }}
                    </p>
                    <p class="mt-1 text-xs text-slate-400">Sur la page actuelle</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-purple-50 text-purple-700">
                    <i class="fa-solid fa-credit-card text-xl"></i>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Montants affichés</p>
                    <p class="mt-2 text-2xl font-extrabold text-slate-900">
                        {{ number_format(
                            (float) $items->sum('montant'),
                            0,
                            ',',
                            ' '
                        ) }}
                        <span class="text-sm font-bold text-slate-500">FCFA</span>
                    </p>
                    <p class="mt-1 text-xs text-slate-400">
                        Somme de tous les statuts de la page
                    </p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-700">
                    <i class="fa-solid fa-money-bill-wave text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Tableau --}}
    <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-5 py-5 sm:px-6">
            <h2 class="font-bold text-slate-900">Historique des transactions</h2>
            <p class="mt-1 text-sm text-slate-500">
                Les paiements les plus récents sont affichés en premier.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-left">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="whitespace-nowrap px-5 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">
                            Référence
                        </th>
                        <th class="whitespace-nowrap px-5 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">
                            Commande
                        </th>
                        <th class="whitespace-nowrap px-5 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">
                            Date
                        </th>
                        <th class="whitespace-nowrap px-5 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">
                            Montant
                        </th>
                        <th class="whitespace-nowrap px-5 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">
                            Mode
                        </th>
                        <th class="whitespace-nowrap px-5 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">
                            Statut
                        </th>
                        <th class="whitespace-nowrap px-5 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">
                            Détail
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse($items as $paiement)
                        @php
                            $statut = strtolower($paiement->statut_paiement ?? '');
                            $couleurStatut = match ($statut) {
                                'reussi' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
                                'echoue', 'échec', 'echec' => 'bg-rose-50 text-rose-700 ring-rose-600/20',
                                'en_attente' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
                                default => 'bg-slate-100 text-slate-600 ring-slate-500/20',
                            };
                        @endphp

                        <tr class="transition hover:bg-slate-50/80">
                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="font-bold text-slate-800">
                                    #{{ $paiement->id_paiement }}
                                </span>
                                <p class="mt-1 max-w-40 truncate text-xs text-slate-400"
                                   title="{{ $paiement->reference_paiement }}">
                                    {{ $paiement->reference_paiement ?: 'Sans référence' }}
                                </p>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                @if($paiement->commande)
                                    <span class="inline-flex items-center gap-2 rounded-lg bg-purple-50 px-3 py-2 text-xs font-bold text-purple-700">
                                        <i class="fa-solid fa-bag-shopping"></i>
                                        CMD-{{ $paiement->commande->id_commande }}
                                    </span>
                                @else
                                    <span class="text-sm text-slate-400">Commande indisponible</span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                @if($paiement->date_paiement)
                                    <p class="text-sm font-medium text-slate-700">
                                        {{ $paiement->date_paiement->format('d/m/Y') }}
                                    </p>
                                    <p class="mt-1 text-xs text-slate-400">
                                        {{ $paiement->date_paiement->format('H:i') }}
                                    </p>
                                @else
                                    <span class="text-sm text-slate-400">—</span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                <p class="font-extrabold text-slate-900">
                                    {{ number_format((float) $paiement->montant, 0, ',', ' ') }}
                                </p>
                                <p class="mt-1 text-xs text-slate-400">FCFA</p>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="inline-flex items-center gap-2 text-sm text-slate-600">
                                    <i class="fa-solid fa-wallet text-slate-400"></i>
                                    {{ ucfirst(str_replace('_', ' ', $paiement->mode_paiement ?? '—')) }}
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="inline-flex items-center gap-2 rounded-full px-3 py-1.5 text-xs font-bold ring-1 ring-inset {{ $couleurStatut }}">
                                    <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                                    {{ ucfirst(str_replace('_', ' ', $paiement->statut_paiement ?? 'inconnu')) }}
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-right">
                                <a href="{{ route('paiements.show', $paiement->id_paiement) }}"
                                   title="Consulter le paiement"
                                   aria-label="Consulter le paiement"
                                   class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-purple-100 bg-purple-50 text-purple-700 transition hover:bg-purple-100">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-16 text-center">
                                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                                    <i class="fa-solid fa-receipt text-2xl"></i>
                                </div>

                                <h3 class="mt-5 font-bold text-slate-800">
                                    Aucun paiement enregistré
                                </h3>
                                <p class="mt-2 text-sm text-slate-500">
                                    Les transactions apparaîtront ici lorsqu'elles seront enregistrées.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($items->hasPages())
            <div class="flex flex-col gap-4 border-t border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-sm text-slate-500">
                    {{ $items->firstItem() }}–{{ $items->lastItem() }}
                    sur {{ $items->total() }} paiement(s)
                </p>
                <div>{{ $items->links() }}</div>
            </div>
        @endif
    </div>
</div>
@endsection
