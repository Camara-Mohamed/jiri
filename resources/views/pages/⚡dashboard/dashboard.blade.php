<div class="flex flex-col gap-12">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <x-ui.titles.h2>Dashboard</x-ui.titles.h2>

        <div class="flex flex-wrap items-center gap-3">
            <button type="button" @click="$dispatch('open-drawer', { form: 'modals::jiris.create', title: 'Ajouter un jiri' })" class="my-transition inline-flex items-center gap-2 rounded-2xl bg-c-green px-4 py-3 font-primary text-sm font-semibold text-c-white hover:bg-c-green/90">
                <x-icons.plus class="size-4" />
                Ajouter un jiri
            </button>
            <button type="button" class="my-transition inline-flex items-center gap-1 rounded-2xl bg-c-green px-4 py-3 font-primary text-sm font-semibold text-c-white hover:bg-c-green/90">
                <x-icons.plus class="size-4" />
                Ajouter un projet
            </button>
            <button type="button" class="my-transition inline-flex items-center gap-1 rounded-2xl bg-c-green px-4 py-3 font-primary text-sm font-semibold text-c-white hover:bg-c-green/90">
                <x-icons.plus class="size-4" />
                Ajouter un contact
            </button>
        </div>
    </div>

    <section class="flex flex-col gap-6">
        <x-ui.titles.h3>Les jiris en cours</x-ui.titles.h3>

        <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($this->currentJiris as $jiri)
                <x-ui.cards.jiri-card
                    :id="$jiri->id"
                    title="{{ $jiri->title }}"
                    status="{{ $jiri->status->label() }}"
                    date="{{ $jiri->formattedDateText() }}"
                    description="{{ $jiri->description }}"
                    href="{{ route('jiri.show', $jiri) }}"
                />
            @empty
                <x-ui.contents.p>Aucun jiri en cours.</x-ui.contents.p>
            @endforelse
        </div>
    </section>

    <section class="flex flex-col gap-6">
        <div class="flex items-end justify-between">
            <x-ui.titles.h3>Les jiris récents</x-ui.titles.h3>

            <a href="{{ route('jiri') }}" class="inline-flex items-center gap-1 font-primary text-sm text-c-green hover:underline">Voir tous les jiris <x-icons.arrow-right class="size-4" /></a>
        </div>

        <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($this->jiris as $jiri)
                <x-ui.cards.jiri-card
                    :id="$jiri->id"
                    title="{{ $jiri->title }}"
                    status="{{ $jiri->status->label() }}"
                    date="{{ $jiri->formattedDateText() }}"
                    description="{{ $jiri->description }}"
                    href="{{ route('jiri.show', $jiri) }}"
                />
            @empty
                <x-ui.contents.p>Il y'a aucun jiri.</x-ui.contents.p>
            @endforelse
        </div>
    </section>

    <section class="flex flex-col gap-6">
        <div class="flex items-end justify-between">
            <x-ui.titles.h3>Les projets</x-ui.titles.h3>

            <a href="{{ route('project') }}" class="inline-flex items-center gap-1 font-primary text-sm text-c-green hover:underline">Voir tous les projets <x-icons.arrow-right class="size-4" /></a>
        </div>

        <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($this->projects as $project)
                <x-ui.cards.project-card
                    title="{{ $project->title }}"
                    description="{{ $project->description }}"
                    href="{{ route('project.show', $project) }}"
                />
            @empty
                <x-ui.contents.p>Il y'a aucun projet.</x-ui.contents.p>
            @endforelse
        </div>
    </section>

    <section class="flex flex-col gap-6">
        <div class="flex items-end justify-between">
            <x-ui.titles.h3>Les contacts</x-ui.titles.h3>

            <a href="{{ route('contact') }}" class="inline-flex items-center gap-1 font-primary text-sm text-c-green hover:underline">Voir tous les contacts <x-icons.arrow-right class="size-4" /></a>
        </div>

        <div class="rounded-2xl bg-c-white my-box-shadow">
            <table class="w-full text-left font-primary text-sm">
                <thead class="bg-bg-light text-text-light">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Initiales</th>
                        <th class="px-6 py-4 font-semibold">Nom</th>
                        <th class="px-6 py-4 font-semibold">Prénom</th>
                        <th class="px-6 py-4 font-semibold">Email</th>
                        <th class="px-6 py-4 font-semibold">Matricule</th>
                        <th class="px-6 py-4 font-semibold">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($this->contacts as $contact)
                        <tr class="border-t border-bg-light text-text-normal">
                            <td class="px-6 py-4 font-secondary">{{ $contact->initials() }}</td>
                            <td class="px-6 py-4">{{ $contact->last_name }}</td>
                            <td class="px-6 py-4">{{ $contact->first_name }}</td>
                            <td class="px-6 py-4">{{ $contact->email ?? '/' }}</td>
                            <td class="px-6 py-4">{{ $contact->matricule ?? '/' }}</td>
                            <td class="px-6 py-4">
                                <livewire:cta
                                    :items="[['label' => 'Voir', 'href' => route('contact.show', $contact)]]"
                                    :key="'cta-contact-'.$contact->id"
                                />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4">
                                <x-ui.contents.p>Il y'a aucun contact.</x-ui.contents.p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
