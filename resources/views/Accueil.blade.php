<x-weather.layout :title="$weather ? 'Météo à '.$weather['name'] : 'Météo'">
    <x-weather.search-form :city="$city" />

    @if ($weather)
        <x-weather.current :weather="$weather" />
    @else
        <div role="alert" class="rounded-xl border border-amber-300 bg-amber-50 p-6 text-amber-950">
            <h1 class="font-semibold">Aucune météo trouvée pour « {{ $city }} »</h1>
            <p class="mt-1">Vérifie l'orthographe et saisis le nom complet de la ville.</p>
        </div>
    @endif
</x-weather.layout>
