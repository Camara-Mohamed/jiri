<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title }} | {{ config('app.name', 'Laravel') }}</title>

    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">

    @fonts

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="min-h-screen bg-c-white">

<div class="flex min-h-[calc(100vh-1.25rem)] overflow-hidden rounded-2xl bg-bg-main">
    <x-layout.sidebar/>

    <main class="ml-72 min-w-0 flex-1 overflow-y-auto p-6 md:p-10">
        {{ $slot }}
    </main>
</div>

<livewire:widgets::drawer/>
<livewire:widgets::modal/>
@livewireScripts

</body>
</html>
