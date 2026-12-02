{{-- resources/views/commandes/_form.blade.php --}}

@csrf

@if(isset($commande))
    @method('PUT')
@endif

<div class="space-y-6">

    {{-- Client --}}
    @if(!isset($commande))
        <div>
            <label for="id_client" class="mb-2 block text-sm font-bold text-slate-700">
                Client <span class="text-rose-500">*</span>
            </label>

            <div class="relative">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">
                    <i class="fa-solid fa-user text-brand-500"></i>
                </div>

                <select name="id_client" id="id_client" required
                        class="block w-full rounded-xl border border-slate-300 bg-white py-3 pl-11 pr-4 text-sm text-slate-900 outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-100 @error('id_client') border-rose-400 @enderror">
                    <option value="">Sélectionner un client</option>

                    @foreach($clients as $client)
                        <option value="{{ $client->id }}"
                            @selected((string) old('id_client') === (string) $client->id)>
                            {{ $client->nom }} {{ $client->prenom }} — {{ $client->email }}
                        </option>
                    @endforeach
                </select>
            </div>

            @error('id_client')
                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
            @enderror
        </div>
    @else
        <div>
            <label class="mb-2 block text-sm font-bold text-slate-700">Client</label>

            <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-purple-100 text-brand-700">
                    <i class="fa-solid fa-user"></i>
                </div>

                <div>
                    <p class="font-bold text-slate-900">
                        {{ $commande->client->nom ?? '' }}
                        {{ $commande->client->prenom ?? '' }}
                    </p>
                    <p class="text-sm text-slate-500">
                        {{ $commande->client->email ?? 'Adresse e-mail indisponible' }}
                    </p>
                </div>
            </div>
        </div>
    @endif

    {{-- Statut : modification uniquement --}}
    @if(isset($commande))
        <div>
            <label for="statut_commande" class="mb-2 block text-sm font-bold text-slate-700">
                Statut de la commande <span class="text-rose-500">*</span>
            </label>

            <div class="relative">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">
                    <i class="fa-solid fa-list-check text-brand-500"></i>
                </div>

                <select name="statut_commande" id="statut_commande" required
                        class="block w-full rounded-xl border border-slate-300 bg-white py-3 pl-11 pr-4 text-sm text-slate-900 outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-100 @error('statut_commande') border-rose-400 @enderror">

                    @foreach([
                        'en_attente' => 'En attente',
                        'echec' => 'Échec',
                        'expiree' => 'Expirée',
                        'annulee' => 'Annulée',
                        'partiellement_annulee' => 'Partiellement annulée',
                    ] as $value => $label)
                        <option value="{{ $value }}"
                            @selected(old('statut_commande', $commande->statut_commande) === $value)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            @error('statut_commande')
                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
            @enderror

            <div class="mt-3 rounded-xl border border-purple-100 bg-purple-50 p-4">
                <p class="text-sm leading-6 text-purple-800">
                    <i class="fa-solid fa-circle-info mr-1"></i>
                    Le statut « Payée » est exclusivement défini par le processus de paiement.
                    Ne sélectionne pas manuellement ce statut.
                </p>
            </div>
        </div>
    @endif

    {{-- Date d'expiration --}}
    <div>
        <label for="date_expiration" class="mb-2 block text-sm font-bold text-slate-700">
            Date d'expiration
            <span class="font-normal text-slate-400">(facultative)</span>
        </label>

        <div class="relative">
            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">
                <i class="fa-regular fa-calendar text-brand-500"></i>
            </div>

            <input type="datetime-local"
                   name="date_expiration"
                   id="date_expiration"
                   value="{{ old('date_expiration', isset($commande) && $commande->date_expiration ? \Illuminate\Support\Carbon::parse($commande->date_expiration)->format('Y-m-d\TH:i') : '') }}"
                   class="block w-full rounded-xl border border-slate-300 bg-white py-3 pl-11 pr-4 text-sm text-slate-900 outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-100 @error('date_expiration') border-rose-400 @enderror">

        </div>

        @error('date_expiration')
            <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
        @enderror

        <p class="mt-2 text-xs leading-5 text-slate-500">
            Définis une date future si la commande doit expirer automatiquement.
        </p>
    </div>

    {{-- Boutons --}}
    <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-between">

        <a href="{{ isset($commande) || isset($clients) ? route('commandes.index') : route('mes-commandes.index') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
            <i class="fa-solid fa-arrow-left"></i>
            Retour
        </a>

        <button type="submit"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-600 px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-brand-700 hover:shadow-md focus:outline-none focus:ring-4 focus:ring-brand-200">
            <i class="fa-solid {{ isset($commande) ? 'fa-floppy-disk' : 'fa-plus' }}"></i>
            {{ isset($commande) ? 'Enregistrer les modifications' : 'Créer la commande' }}
        </button>

    </div>
</div>

