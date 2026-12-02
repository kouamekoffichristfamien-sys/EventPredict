
{{-- resources/views/controles_billets/_form.blade.php --}}

@csrf

<div class="space-y-6">

    {{-- Code QR --}}
    <div>
        <label for="qr_token" class="mb-2 block text-sm font-bold text-slate-700">
            Code QR du billet <span class="text-rose-500">*</span>
        </label>

        <div class="relative">
            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">
                <i class="fa-solid fa-qrcode text-lg text-brand-500"></i>
            </div>

            <input
                type="text"
                name="qr_token"
                id="qr_token"
                value="{{ old('qr_token') }}"
                maxlength="255"
                required
                autofocus
                autocomplete="off"
                placeholder="Scanner ou saisir le code du billet"
                class="block w-full rounded-xl border px-4 py-3 pl-12 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:ring-4
                @error('qr_token')
                    border-rose-400 focus:border-rose-500 focus:ring-rose-100
                @else
                    border-slate-300 focus:border-brand-500 focus:ring-brand-100
                @enderror"
            >
        </div>

        @error('qr_token')
            <p class="mt-2 flex items-center gap-2 text-sm text-rose-600">
                <i class="fa-solid fa-circle-exclamation"></i>
                {{ $message }}
            </p>
        @enderror

        <p class="mt-2 text-xs text-slate-500">
            <i class="fa-solid fa-circle-info mr-1"></i>
            Saisissez le token du billet ou collez l'URL contenue dans son QR Code.
        </p>
    </div>

    {{-- Commentaire --}}
    <div>
        <label for="commentaire" class="mb-2 block text-sm font-bold text-slate-700">
            Commentaire
            <span class="font-normal text-slate-400">(facultatif)</span>
        </label>

        <textarea
            name="commentaire"
            id="commentaire"
            rows="4"
            maxlength="255"
            placeholder="Ajouter une observation si nécessaire..."
            class="block w-full resize-y rounded-xl border px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-brand-500 focus:ring-4 focus:ring-brand-100
            @error('commentaire')
                border-rose-400
            @else
                border-slate-300
            @enderror"
        >{{ old('commentaire') }}</textarea>

        @error('commentaire')
            <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
        @enderror

        <p class="mt-1 text-right text-xs text-slate-400">
            255 caractères maximum
        </p>
    </div>

    {{-- Actions --}}
    <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-between">

        <a
            href="{{ route('controles-billets.index') }}"
            class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50"
        >
            <i class="fa-solid fa-arrow-left"></i>
            Retour à l'historique
        </a>

        <button
            type="submit"
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-600 px-6 py-3 text-sm font-bold text-white shadow-md transition hover:bg-brand-700 hover:shadow-lg focus:outline-none focus:ring-4 focus:ring-brand-200"
        >
            <i class="fa-solid fa-shield-halved"></i>
            Vérifier le billet
        </button>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector('#controle-billet-form');
    const input = document.querySelector('#qr_token');

    if (!form || !input) {
        return;
    }

    form.addEventListener('submit', function () {
        const valeur = input.value.trim();

        // Si une URL complète est saisie, extraire le token
        // de /billets/verification/{token}.
        try {
            const url = new URL(valeur);

            const correspondance = url.pathname.match(
                /\/billets\/verification\/([A-Za-z0-9]+)\/?$/
            );

            if (correspondance) {
                input.value = correspondance[1];
            }
        } catch (error) {
            // La valeur n'est pas une URL : elle est déjà considérée
            // comme un token brut.
        }
    });
});
</script>
