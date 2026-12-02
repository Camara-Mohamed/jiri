<x-public.auth>
    <div class="flex flex-col gap-6">
        <h1 class="text-2xl font-normal text-black">Vérifiez votre adresse e-mail</h1>

        @if (session('status') === 'verification-link-sent')
            <x-form.status message="Un nouveau lien vous à été envoyé." />
        @endif

        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <x-form.button type="submit">Renvoyer l'e-mail de vérification</x-form.button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <x-form.button type="submit" variant="secondary">Se déconnecter</x-form.button>
        </form>
    </div>
</x-public.auth>
