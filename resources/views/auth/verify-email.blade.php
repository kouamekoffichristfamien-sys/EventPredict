
<x-guest-layout title="Vérification de l'adresse e-mail">

    <div class="ep-form-heading">
        <span class="ep-eyebrow">DERNIÈRE ÉTAPE</span>
        <h2>Vérifiez votre boîte mail 📩</h2>
        <p>
            Merci de vous être inscrit sur EventPredict.
            Pour sécuriser votre compte, confirmez votre adresse
            e-mail grâce au lien qui vous a été envoyé.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="ep-alert ep-alert-success" role="status">
            <strong>E-mail envoyé !</strong>
            <p>
                Un nouveau lien de vérification vient d'être envoyé
                à l'adresse associée à votre compte.
            </p>
        </div>
    @endif

    @if ($errors->any())
        <div class="ep-alert" role="alert">
            <strong>Une erreur est survenue.</strong>
            <p>Veuillez réessayer.</p>
        </div>
    @endif

    <div class="ep-form">
        <div class="ep-field">
            <div class="ep-verification-icon" aria-hidden="true">
                ✉
            </div>

            <p class="ep-verification-text">
                Ouvrez l'e-mail de vérification envoyé par
                EventPredict et cliquez sur le lien qu'il contient.
                Pensez à vérifier vos courriers indésirables.
            </p>
        </div>

        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <button type="submit" class="ep-button">
                <span>Renvoyer l'e-mail de vérification</span>
                <span aria-hidden="true">→</span>
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="ep-secondary-button">
                Se déconnecter
            </button>
        </form>
    </div>

</x-guest-layout>
