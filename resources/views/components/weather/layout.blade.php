@props(['title' => 'Météo'])

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 font-sans text-slate-900 antialiased">
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-3xl items-center px-4 py-4">
            <a href="{{ route('weather.index') }}" class="text-lg font-semibold">IUT Météo</a>
        </div>
    </header>

    <main class="mx-auto max-w-3xl space-y-6 px-4 py-8">
        {{ $slot }}
    </main>
</body>

</html>
