<x-public.auth>
    <h1>Vérifiez votre adresse e-mail</h1>

    @if (session('status') === 'verification-link-sent')
        <p role="status">Un nouveau lien vous à été envoyé.</p>
    @endif

    <form method="POST" action="{{ route('verification.send') }}">
        @csrf

        <button type="submit">Renvoyer l'e-mail de vérification</button>
    </form>

    <form method="POST" action="{{ route('logout') }}">
        @csrf

        <button type="submit">Se déconnecter</button>
    </form>
</x-public.auth>
