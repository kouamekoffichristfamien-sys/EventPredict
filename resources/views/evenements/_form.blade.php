@csrf

@if(isset($evenement) && $evenement->exists)
    @method('PUT')
@endif

@php
    $estAdmin = auth()->user()
        ->roles()
        ->where('libelle_role', 'administrateur')
        ->exists();
@endphp

<div class="space-y-7">

    {{-- Informations générales --}}
    <section class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-7">
        <div class="mb-6 flex items-start gap-3">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-purple-50 text-purple-600">
                <i class="fa-solid fa-calendar-days text-lg"></i>
            </div>
            <div>
                <h2 class="text-lg font-bold text-slate-900">Informations générales</h2>
                <p class="mt-1 text-sm text-slate-500">Présentez votre événement aux participants.</p>
            </div>
        </div>

        <div class="space-y-5">
            <div>
                <label for="titre" class="mb-2 block text-sm font-semibold text-slate-700">
                    Titre de l'événement <span class="text-red-500">*</span>
                </label>
                <input type="text" name="titre" id="titre"
                    value="{{ old('titre', $evenement->titre ?? '') }}"
                    maxlength="180" required
                    placeholder="Ex. Festival culturel de Yamoussoukro"
                    class="w-full rounded-xl border px-4 py-3 text-sm outline-none transition focus:border-purple-500 focus:ring-4 focus:ring-purple-100 @error('titre') border-red-400 bg-red-50 @else border-slate-200 bg-slate-50 @enderror">
                @error('titre')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="mb-2 block text-sm font-semibold text-slate-700">
                    Description
                </label>
                <textarea name="description" id="description" rows="5"
                    placeholder="Décrivez le programme, les activités et les informations utiles..."
                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-purple-500 focus:bg-white focus:ring-4 focus:ring-purple-100 @error('description') border-red-400 bg-red-50 @enderror">{{ old('description', $evenement->description ?? '') }}</textarea>
                @error('description')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <label for="type_evenement" class="mb-2 block text-sm font-semibold text-slate-700">
                        Type d'événement <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="type_evenement" id="type_evenement"
                        value="{{ old('type_evenement', $evenement->type_evenement ?? '') }}"
                        maxlength="80" required list="liste-types" placeholder="Concert, conférence..."
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-purple-500 focus:bg-white focus:ring-4 focus:ring-purple-100 @error('type_evenement') border-red-400 @enderror">
                    @error('type_evenement')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="ville" class="mb-2 block text-sm font-semibold text-slate-700">
                        Ville <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="ville" id="ville"
                        value="{{ old('ville', $evenement->ville ?? '') }}"
                        maxlength="120" required list="liste-villes" placeholder="Ex. Yamoussoukro"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-purple-500 focus:bg-white focus:ring-4 focus:ring-purple-100 @error('ville') border-red-400 @enderror">
                    @error('ville')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="lieu" class="mb-2 block text-sm font-semibold text-slate-700">
                    Lieu précis <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <i class="fa-solid fa-location-dot absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input type="text" name="lieu" id="lieu"
                        value="{{ old('lieu', $evenement->lieu ?? '') }}"
                        maxlength="180" required placeholder="Ex. Palais des congrès"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-11 pr-4 text-sm outline-none focus:border-purple-500 focus:bg-white focus:ring-4 focus:ring-purple-100 @error('lieu') border-red-400 @enderror">
                </div>
                @error('lieu')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </section>

    {{-- Planification --}}
    <section class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-7">
        <div class="mb-6 flex items-start gap-3">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-violet-50 text-violet-600">
                <i class="fa-regular fa-clock text-lg"></i>
            </div>
            <div>
                <h2 class="text-lg font-bold text-slate-900">Dates et capacité</h2>
                <p class="mt-1 text-sm text-slate-500">Définissez la période et le nombre de places.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div>
                <label for="date_debut" class="mb-2 block text-sm font-semibold text-slate-700">
                    Début <span class="text-red-500">*</span>
                </label>
                <input type="datetime-local" name="date_debut" id="date_debut"
                    value="{{ old('date_debut', isset($evenement) && $evenement->date_debut ? \Illuminate\Support\Carbon::parse($evenement->date_debut)->format('Y-m-d\TH:i') : '') }}"
                    required
                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-purple-500 focus:bg-white focus:ring-4 focus:ring-purple-100 @error('date_debut') border-red-400 @enderror">
                @error('date_debut')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="date_fin" class="mb-2 block text-sm font-semibold text-slate-700">
                    Fin <span class="text-red-500">*</span>
                </label>
                <input type="datetime-local" name="date_fin" id="date_fin"
                    value="{{ old('date_fin', isset($evenement) && $evenement->date_fin ? \Illuminate\Support\Carbon::parse($evenement->date_fin)->format('Y-m-d\TH:i') : '') }}"
                    required
                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-purple-500 focus:bg-white focus:ring-4 focus:ring-purple-100 @error('date_fin') border-red-400 @enderror">
                @error('date_fin')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="sm:col-span-2">
                <label for="capacite" class="mb-2 block text-sm font-semibold text-slate-700">
                    Capacité maximale <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <i class="fa-solid fa-users absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input type="number" name="capacite" id="capacite"
                        value="{{ old('capacite', $evenement->capacite ?? '') }}"
                        min="1" required placeholder="Nombre maximal de participants"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-11 pr-4 text-sm outline-none focus:border-purple-500 focus:bg-white focus:ring-4 focus:ring-purple-100 @error('capacite') border-red-400 @enderror">
                </div>
                @error('capacite')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </section>

    {{-- Image et données pour la prédiction IA --}}
    <section class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-7">
        <div class="mb-6 flex items-start gap-3">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-fuchsia-50 text-fuchsia-600">
                <i class="fa-solid fa-brain text-lg"></i>
            </div>
            <div>
                <h2 class="text-lg font-bold text-slate-900">Image et prévision des ventes</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Facultatif. Ces données servent au modèle d'intelligence artificielle pour estimer les ventes de billets.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div>
                <label for="prix_moyen_fcfa" class="mb-2 block text-sm font-semibold text-slate-700">
                    Prix moyen du billet
                </label>
                <div class="relative">
                    <input type="number" name="prix_moyen_fcfa" id="prix_moyen_fcfa"
                        value="{{ old('prix_moyen_fcfa', isset($evenement) && $evenement->prix_moyen_fcfa !== null ? (int) $evenement->prix_moyen_fcfa : '') }}"
                        min="0" step="1" placeholder="Ex. 5000"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-4 pr-16 text-sm outline-none focus:border-purple-500 focus:bg-white focus:ring-4 focus:ring-purple-100 @error('prix_moyen_fcfa') border-red-400 @enderror">
                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-semibold text-slate-400">FCFA</span>
                </div>
                @error('prix_moyen_fcfa')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-2 text-xs text-slate-500">Si vide : moyenne des prix de vos catégories de billets.</p>
            </div>

            <div>
                <label for="jours_promo" class="mb-2 block text-sm font-semibold text-slate-700">
                    Nombre de jours de promotion
                </label>
                <input type="number" name="jours_promo" id="jours_promo"
                    value="{{ old('jours_promo', $evenement->jours_promo ?? '') }}"
                    min="0" max="3650" step="1" placeholder="Ex. 14"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-purple-500 focus:bg-white focus:ring-4 focus:ring-purple-100 @error('jours_promo') border-red-400 @enderror">
                @error('jours_promo')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-2 text-xs text-slate-500">Durée de la campagne de promotion. Si vide : 0 jour.</p>
            </div>

            <div class="sm:col-span-2">
                <label for="image" class="mb-2 block text-sm font-semibold text-slate-700">
                    Image de l'événement
                </label>

                @if(isset($evenement) && $evenement->exists && $evenement->image_url)
                    <img src="{{ $evenement->image_url }}" alt="Image actuelle de l'événement"
                         class="mb-3 h-36 w-auto rounded-xl border border-slate-200 object-cover">
                @endif

                <input type="file" name="image" id="image" accept="image/png,image/jpeg,image/webp"
                    class="block w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-600 file:mr-4 file:rounded-lg file:border-0 file:bg-purple-600 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-purple-700 @error('image') border-red-400 @enderror">
                @error('image')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-2 text-xs text-slate-500">JPG, PNG ou WebP, 2 Mo maximum.</p>
            </div>
        </div>

        <p class="mt-5 rounded-xl bg-fuchsia-50 p-3 text-xs leading-5 text-fuchsia-800">
            <i class="fa-solid fa-circle-info mr-1"></i>
            Le modèle a appris sur des événements de 500 à 30 000 places, avec des prix de 2 000 à 50 000 FCFA
            et des promotions de 3 à 59 jours. Hors de ces valeurs, l'estimation est moins fiable.
        </p>
    </section>

    {{-- Organisation --}}
    <section class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-7">
        <div class="mb-6 flex items-start gap-3">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                <i class="fa-solid fa-sliders text-lg"></i>
            </div>
            <div>
                <h2 class="text-lg font-bold text-slate-900">Organisation et publication</h2>
                <p class="mt-1 text-sm text-slate-500">Configurez les options de votre événement.</p>
            </div>
        </div>

        <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4 transition hover:border-purple-300">
            <input type="hidden" name="artiste_populaire" value="0">
            <input type="checkbox" name="artiste_populaire" id="artiste_populaire" value="1"
                @checked(old('artiste_populaire', $evenement->artiste_populaire ?? false))
                class="mt-1 h-4 w-4 rounded border-slate-300 text-purple-600 focus:ring-purple-500">
            <span>
                <span class="block text-sm font-semibold text-slate-800">Artiste populaire</span>
                <span class="mt-1 block text-xs leading-5 text-slate-500">Indique si l'événement met en vedette un artiste populaire.</span>
            </span>
        </label>

        @error('artiste_populaire')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror

        @if($estAdmin)
            <div class="mt-5">
                <label for="id_organisateur" class="mb-2 block text-sm font-semibold text-slate-700">
                    Organisateur <span class="text-red-500">*</span>
                </label>
                <select name="id_organisateur" id="id_organisateur" required
                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-purple-500 focus:bg-white focus:ring-4 focus:ring-purple-100 @error('id_organisateur') border-red-400 @enderror">
                    <option value="">Choisir un organisateur</option>
                    @foreach($organisateurs as $organisateur)
                        <option value="{{ $organisateur->id }}"
                            @selected((string) old('id_organisateur', $evenement->id_organisateur ?? '') === (string) $organisateur->id)>
                            {{ $organisateur->nom }} {{ $organisateur->prenom }} — {{ $organisateur->email }}
                        </option>
                    @endforeach
                </select>
                @error('id_organisateur')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        @endif

        @if(isset($evenement) && $evenement->exists)
            <div class="mt-5">
                <label for="statut" class="mb-2 block text-sm font-semibold text-slate-700">Statut</label>
                <select name="statut" id="statut"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-purple-500 focus:bg-white focus:ring-4 focus:ring-purple-100 @error('statut') border-red-400 @enderror">
                    @foreach(['brouillon' => 'Brouillon', 'publie' => 'Publié', 'annule' => 'Annulé', 'termine' => 'Terminé'] as $valeur => $libelle)
                        <option value="{{ $valeur }}" @selected(old('statut', $evenement->statut) === $valeur)>
                            {{ $libelle }}
                        </option>
                    @endforeach
                </select>
                @error('statut')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-2 text-xs text-slate-500">Les transitions de statut restent contrôlées par le contrôleur.</p>
            </div>
        @endif
    </section>

    {{-- Actions --}}
    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
        <a href="{{ route('evenements.index') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
            <i class="fa-solid fa-arrow-left"></i>
            Annuler
        </a>

        <button type="submit"
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-purple-600 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-purple-600/20 transition hover:bg-purple-700 focus:outline-none focus:ring-4 focus:ring-purple-200">
            <i class="fa-solid fa-floppy-disk"></i>
            {{ isset($evenement) && $evenement->exists ? 'Enregistrer les modifications' : 'Créer l’événement' }}
        </button>
    </div>
</div>

{{-- Suggestions basées sur les valeurs connues du modèle IA (la saisie libre reste possible) --}}
<datalist id="liste-types">
    @foreach(['concert', 'conférence', 'festival', 'match', 'spectacle humour'] as $type)
        <option value="{{ $type }}"></option>
    @endforeach
</datalist>
<datalist id="liste-villes">
    @foreach(['Abidjan', 'Bouaké', 'Daloa', 'San-Pédro', 'Yamoussoukro'] as $ville)
        <option value="{{ $ville }}"></option>
    @endforeach
</datalist>
