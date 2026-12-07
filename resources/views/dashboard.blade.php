<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">Météo</h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-3xl space-y-6 px-4 sm:px-6 lg:px-8">
            <x-weather.search-form :search="$search" />

            @if ($weather)
                <x-weather.current :weather="$weather" />
            @else
                <div role="alert" class="rounded-xl border border-amber-300 bg-amber-50 p-6 text-amber-950">
                    <h1 class="font-semibold">Aucune météo trouvée pour « {{ $search }} »</h1>
                    <p class="mt-1">Vérifie l'orthographe et saisis le nom complet de la ville.</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>

