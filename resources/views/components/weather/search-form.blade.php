@props(['search' => ''])

<form method="GET" action="{{ route('dashboard') }}" role="search" class="flex gap-2">
    <label for="place" class="sr-only">Ville</label>
    <input
        id="place"
        type="text"
        name="place"
        value="{{ $search }}"
        placeholder="Ex : Lyon, Marseille..."
        required
        class="min-w-0 flex-1 rounded-lg border border-slate-300 bg-white px-4 py-2"
    >
    <button type="submit" class="cursor-pointer rounded-lg bg-sky-700 px-5 py-2 font-medium text-white hover:bg-sky-800">
        Rechercher
    </button>
</form>