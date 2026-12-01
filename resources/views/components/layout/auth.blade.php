@props(['title' => 'Jiri'])

<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} | {{ config('app.name') }}</title>
</head>
<body>
    {{ $slot }}
</body>
</html>
