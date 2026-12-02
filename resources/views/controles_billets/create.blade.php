
{{-- resources/views/controles_billets/create.blade.php --}}

@extends('layouts.app')

@section('title', 'Vérifier un billet - EventPredict')

@section('header')
    <div>
        <p class="mb-1 text-sm font-bold uppercase tracking-wider text-brand-600">
            Sécurité événementielle
        </p>
        <h1 class="text-2xl font-extrabold text-slate-900 md:text-3xl">
            Contrôle d'un billet
        </h1>
        <p class="mt-1 text-sm text-slate-500">
            Vérifiez l'authenticité et le statut d'un billet avant l'accès à l'événement.
        </p>
    </div>
@endsection

@section('content')

<div class="mx-auto max-w-3xl space-y-6">

    {{-- Bannière --}}
    <div class="overflow-hidden rounded-3xl bg-gradient-to-r from-brand-900 via-brand-800 to-fuchsia-900 p-6 text-white shadow-lg md:p-8">
        <div class="flex items-start gap-4">
            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-white/10">
                <i class="fa-solid fa-qrcode text-2xl"></i>
            </div>

            <div>
                <h2 class="text-xl font-extrabold md:text-2xl">
                    Vérification en temps réel
                </h2>
                <p class="mt-2 text-sm leading-6 text-purple-100">
                    Scannez le QR Code du billet avec votre caméra ou saisissez
                    manuellement son code. Le système vérifiera son statut
                    et enregistrera le résultat du contrôle.
                </p>
            </div>
        </div>
    </div>

    {{-- Formulaire --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-100 px-6 py-5 md:px-8">
            <h2 class="flex items-center gap-3 font-bold text-slate-900">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-purple-50 text-brand-600">
                    <i class="fa-solid fa-ticket"></i>
                </span>
                Informations du billet
            </h2>
            <p class="mt-2 text-sm text-slate-500">
                Les champs marqués d'un astérisque sont obligatoires.
            </p>
        </div>

        <div class="space-y-6 p-6 md:p-8">

            {{-- Scanner QR Code --}}
            <div class="rounded-2xl border border-purple-100 bg-purple-50/50 p-5">

                <div class="flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-white text-brand-600 shadow-sm">
                        <i class="fa-solid fa-camera text-lg"></i>
                    </span>

                    <div>
                        <h3 class="font-extrabold text-slate-900">
                            Scanner le QR Code
                        </h3>
                        <p class="text-xs text-slate-500">
                            Utilisez la caméra de votre appareil.
                        </p>
                    </div>
                </div>

                {{-- Zone caméra --}}
                <div id="scanner-container" class="mt-5 hidden">

                    <div class="overflow-hidden rounded-xl border border-slate-200 bg-slate-900 p-2">
                        <div id="qr-reader" class="w-full"></div>
                    </div>

                    <p class="mt-3 text-center text-xs text-slate-500">
                        Placez le QR Code devant la caméra et maintenez votre appareil stable.
                    </p>
                </div>

                {{-- Message de statut --}}
                <div id="scanner-status"
                     class="mt-4 rounded-xl bg-white p-3 text-sm text-slate-600"
                     role="status"
                     aria-live="polite">
                    <i class="fa-solid fa-circle-info mr-2 text-brand-600"></i>
                    Le scanner est arrêté.
                </div>

                {{-- Actions caméra --}}
                <div class="mt-4 flex flex-col gap-3 sm:flex-row">

                    <button type="button"
                            id="start-scanner"
                            class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl bg-brand-600 px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-brand-700">
                        <i class="fa-solid fa-camera"></i>
                        Démarrer le scanner
                    </button>

                    <button type="button"
                            id="stop-scanner"
                            disabled
                            class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-bold text-slate-500 transition hover:bg-slate-100 disabled:cursor-not-allowed disabled:opacity-50">
                        <i class="fa-solid fa-stop"></i>
                        Arrêter le scanner
                    </button>

                </div>

                <p class="mt-3 text-xs leading-5 text-slate-500">
                    <i class="fa-solid fa-shield-halved mr-1"></i>
                    L'accès à la caméra nécessite votre autorisation.
                    Sur un téléphone, la page doit généralement être ouverte en HTTPS.
                </p>

            </div>

            {{-- Séparateur --}}
            <div class="relative">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-slate-200"></div>
                </div>
                <div class="relative flex justify-center">
                    <span class="bg-white px-4 text-xs font-semibold uppercase tracking-wider text-slate-400">
                        Ou saisie manuelle
                    </span>
                </div>
            </div>

            {{-- Formulaire Laravel --}}
            <form
                id="controle-billet-form"
                action="{{ route('controles-billets.store') }}"
                method="POST"
                autocomplete="off"
            >
                @include('controles_billets._form')
            </form>

        </div>
    </div>

    {{-- Informations de sécurité --}}
    <div class="rounded-2xl border border-purple-100 bg-purple-50 p-5">
        <div class="flex items-start gap-3">
            <i class="fa-solid fa-circle-info mt-1 text-lg text-brand-600"></i>
            <div>
                <h3 class="font-bold text-slate-900">À savoir</h3>
                <p class="mt-1 text-sm leading-6 text-slate-600">
                    Un billet valide est marqué comme utilisé après son acceptation.
                    Un billet déjà utilisé ou dont le statut n'est pas valide sera refusé.
                    Chaque tentative est enregistrée dans l'historique des contrôles.
                </p>
            </div>
        </div>
    </div>

</div>

{{-- Bibliothèque du scanner --}}
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const startButton = document.getElementById('start-scanner');
    const stopButton = document.getElementById('stop-scanner');
    const scannerContainer = document.getElementById('scanner-container');
    const statusBox = document.getElementById('scanner-status');
    const form = document.getElementById('controle-billet-form');

    // Champ QR Code du formulaire _form.blade.php
    const tokenInput = form.querySelector('[name="qr_token"]');

    let scanner = null;
    let scannerRunning = false;
    let processingScan = false;

    function updateStatus(message, type = 'info') {

        const styles = {
            info: 'text-slate-600',
            success: 'text-emerald-700',
            error: 'text-rose-700',
            warning: 'text-amber-700'
        };

        const icons = {
            info: 'fa-circle-info',
            success: 'fa-circle-check',
            error: 'fa-circle-xmark',
            warning: 'fa-triangle-exclamation'
        };

        statusBox.className = 'mt-4 rounded-xl bg-white p-3 text-sm ' +
            (styles[type] || styles.info);

        statusBox.innerHTML =
            '<i class="fa-solid ' + icons[type] + ' mr-2"></i>' +
            message;
    }

    // Extrait le token d'une URL EventPredict ou conserve le contenu brut.
    function extractToken(decodedText) {

        const value = decodedText.trim();

        try {
            const url = new URL(value);

            const match = url.pathname.match(
                /\/billets\/verification\/([A-Za-z0-9]+)\/?$/
            );

            if (match) {
                return match[1];
            }

        } catch (error) {
            // Le QR Code peut contenir directement le token.
        }

        return value;
    }

    async function stopScanner() {

        if (!scanner || !scannerRunning) {
            return;
        }

        try {
            await scanner.stop();
            scannerRunning = false;

            await scanner.clear();

            scannerContainer.classList.add('hidden');
            startButton.disabled = false;
            stopButton.disabled = true;

        } catch (error) {
            console.error('Erreur arrêt scanner :', error);
        }
    }

    async function startScanner() {

        if (typeof Html5Qrcode === 'undefined') {
            updateStatus(
                'Impossible de charger la bibliothèque du scanner. Vérifiez votre connexion Internet.',
                'error'
            );
            return;
        }

        if (scannerRunning) {
            return;
        }

        try {

            processingScan = false;

            scannerContainer.classList.remove('hidden');
            startButton.disabled = true;

            updateStatus(
                'Initialisation de la caméra. Veuillez autoriser son accès...',
                'info'
            );

            scanner = new Html5Qrcode('qr-reader');

            const config = {
                fps: 10,
                qrbox: function (width, height) {
                    const size = Math.min(width, height) * 0.75;
                    return {
                        width: Math.floor(size),
                        height: Math.floor(size)
                    };
                },
                aspectRatio: 1
            };

            // Demande prioritairement la caméra arrière.
            try {

                await scanner.start(
                    { facingMode: 'environment' },
                    config,
                    onScanSuccess,
                    function () {}
                );

            } catch (cameraError) {

                // Solution de repli : recherche des caméras disponibles.
                const cameras = await Html5Qrcode.getCameras();

                if (!cameras || cameras.length === 0) {
                    throw cameraError;
                }

                const backCamera = cameras.find(camera =>
                    /back|rear|arrière|environment/i.test(camera.label)
                );

                const selectedCamera = backCamera || cameras[0];

                await scanner.start(
                    selectedCamera.id,
                    config,
                    onScanSuccess,
                    function () {}
                );
            }

            scannerRunning = true;
            stopButton.disabled = false;

            updateStatus(
                'Caméra activée. Placez le QR Code devant votre appareil.',
                'success'
            );

        } catch (error) {

            console.error('Erreur caméra :', error);

            scannerRunning = false;
            startButton.disabled = false;
            stopButton.disabled = true;

            if (scanner) {
                try {
                    await scanner.clear();
                } catch (clearError) {
                    console.error(clearError);
                }
            }

            scanner = null;
            scannerContainer.classList.add('hidden');

            updateStatus(
                'Impossible d\'accéder à la caméra. Vérifiez les autorisations, votre connexion HTTPS et la disponibilité de la caméra. Vous pouvez saisir le code manuellement.',
                'error'
            );
        }
    }

    async function onScanSuccess(decodedText) {

        if (processingScan) {
            return;
        }

        processingScan = true;

        const token = extractToken(decodedText);

        // Remplit automatiquement le champ utilisé par Laravel.
        tokenInput.value = token;

        updateStatus(
            'QR Code détecté ! Le code a été placé dans le formulaire. Vérifiez-le puis validez le contrôle.',
            'success'
        );

        await stopScanner();

        tokenInput.focus();
    }

    startButton.addEventListener('click', startScanner);

    stopButton.addEventListener('click', async function () {

        await stopScanner();

        updateStatus(
            'Scanner arrêté. Vous pouvez le redémarrer quand vous le souhaitez.',
            'warning'
        );
    });

    // Évite de soumettre le formulaire avec un champ QR vide.
    form.addEventListener('submit', function (event) {

        if (!tokenInput || !tokenInput.value.trim()) {
            event.preventDefault();

            updateStatus(
                'Veuillez scanner un QR Code ou saisir un token avant de continuer.',
                'error'
            );

            tokenInput?.focus();
        }
    });

});
</script>

@endsection
