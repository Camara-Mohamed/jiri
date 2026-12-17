@php
    $items = [
        ['label' => 'Dashboard', 'route' => 'dashboard', 'icon' => 'layout-dashboard'],
        ['label' => 'Les Jiris', 'route' => 'jiri', 'icon' => 'presentation'],
        ['label' => 'Les Contacts', 'route' => 'contact', 'icon' => 'contact-round'],
        ['label' => 'Les Projets', 'route' => 'project', 'icon' => 'file-text'],
    ];
@endphp

<aside class="fixed top-0 flex h-screen w-72 shrink-0 flex-col justify-between self-start rounded-r-2xl bg-c-green p-6">
    <div class="flex flex-col gap-12">
        <a href="{{ route('dashboard') }}" class="text-center font-secondary text-6xl text-c-white">
            JIRI

            {{-- TODO : LOGO --}}
        </a>

        <nav class="flex flex-col gap-2">
            @foreach ($items as $item)
                @php($active = request()->routeIs($item['route']) || request()->routeIs($item['route'].'.*'))

                <a
                    href="{{ route($item['route']) }}"
                    @class([
                        'flex items-center gap-3 rounded-2xl px-6 py-3 font-secondary text-base my-transition',
                        'bg-c-green-hover text-text-normal' => $active,
                        'text-c-white hover:bg-c-green-hover hover:text-text-normal' => ! $active,
                    ])
                >
                    <x-dynamic-component :component="'icons.'.$item['icon']" class="size-5 shrink-0" />
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>
    </div>

    <div class="flex flex-col gap-8">
        @auth
            <div class="flex items-center gap-3">
                <div
                    class="flex size-12 shrink-0 items-center justify-center rounded-full bg-c-green-hover font-secondary text-xl text-text-normal">
                    {{ auth()->user()->initials() }}
                </div>

                <div class="text-c-white">
                    <p class="truncate font-secondary">{{ auth()->user()->name }}</p>
                    <p class="truncate text-xs">{{ auth()->user()->email }}</p>
                </div>
            </div>
        @endauth

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button
                type="submit"
                class="flex w-full items-center gap-3 rounded-2xl bg-c-alert-light px-6 py-3 text-left font-secondary text-c-alert my-transition hover:bg-c-alert hover:text-c-white"
            >
                <x-icons.log-out class="size-5 shrink-0" />
                Se Déconnecter
            </button>
        </form>
    </div>
</aside>
