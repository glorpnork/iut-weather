@props(['city' => ''])

<form method="GET" action="{{ route('weather.index') }}" role="search" class="flex gap-2">
    <label for="city" class="sr-only">Ville</label>
    <input
        id="city"
        type="text"
        name="city"
        value="{{ $city }}"
        placeholder="Ex : Lyon, Marseille..."
        required
        class="min-w-0 flex-1 rounded-lg border border-slate-300 bg-white px-4 py-2 focus:outline-2 focus:outline-sky-600"
    >
    <button type="submit" class="cursor-pointer rounded-lg bg-sky-700 px-5 py-2 font-medium text-white hover:bg-sky-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-700">
        Rechercher
    </button>
</form>
