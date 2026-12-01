<div>
    <h1>Dashboard</h1>

    <form action="{{ route('logout') }}" method="POST">
        @csrf

        <button type="submit" class="cursor-pointer">
            Se Déconnecter
        </button>
    </form>
</div>
