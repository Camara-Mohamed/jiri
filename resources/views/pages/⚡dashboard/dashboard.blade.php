<div>
    <h1>Dashboard</h1>

    <form action="{{ route('logout') }}" method="POST">
        @csrf

        <x-ui.button type="submit">
            Se Déconnecter
        </x-ui.button>
    </form>

    <h2>Les Jiris</h2>
    <ul>
        @forelse($this->jiris as $jiri)
            <li>
                <span>{{ $jiri->status->label() }}</span>
                <h3>{{ $jiri->title }}</h3>
                <p>{{ $jiri->formattedDateText() }} | {{ $jiri->formattedTimeStartAndEnd() }} | {{ $jiri->local }}</p>
                <a href="#">En savoir plus -></a>
            </li>
        @empty
            <li>Il y'a aucun jiri.</li>
        @endforelse
    </ul>

    <h2>Les Projets</h2>
    <ul>
        @forelse($this->projects as $project)
            <li>
                <h3>{{ $project->title }}</h3>
                <p>{{ $project->description }}</p>
                <a href="#">En savoir plus -></a>
            </li>
        @empty
            <li>Il y'a aucun projet.</li>
        @endforelse
    </ul>

    <h2>Les Contacts</h2>
    <ul>
        @forelse($this->contacts as $contact)
            <li>{{ $contact->fullName() }} - {{ $contact->email }} | {{ $contact->matricule ?? '' }}</li>
        @empty
            <li>Il y'a aucun contact.</li>
        @endforelse
    </ul>
</div>
