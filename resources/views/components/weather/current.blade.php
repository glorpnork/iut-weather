@props(['weather'])

@php
    $condition = $weather['weather'][0];
    $localTime = fn (int $timestamp) => \Illuminate\Support\Carbon::createFromTimestamp($timestamp)
        ->utcOffset(intdiv($weather['timezone'], 60))
        ->format('H:i');
@endphp

<section class="overflow-hidden rounded-xl border border-slate-200 bg-white">
    <div class="flex items-center justify-between gap-4 bg-sky-800 p-6 text-white">
        <div class="min-w-0">
            <h1 class="text-2xl font-semibold break-words">{{ $weather['name'] }} ({{ $weather['sys']['country'] }})</h1>
            <p class="mt-1 text-sky-100">Relevé à {{ $localTime($weather['dt']) }}, heure locale</p>
            <p class="mt-4 text-6xl font-semibold">{{ round($weather['main']['temp']) }}&nbsp;°C</p>
            <p class="mt-2 text-lg">{{ Str::ucfirst($condition['description']) }}</p>
        </div>
        <img
            src="https://openweathermap.org/img/wn/{{ $condition['icon'] }}@4x.png"
            alt=""
            class="size-28 shrink-0 sm:size-40"
        >
    </div>

    <dl class="grid grid-cols-2 gap-px bg-slate-200 sm:grid-cols-3">
        <x-weather.stat label="Ressenti">{{ round($weather['main']['feels_like']) }} °C</x-weather.stat>
        <x-weather.stat label="Humidité">{{ $weather['main']['humidity'] }} %</x-weather.stat>
        <x-weather.stat label="Vent">{{ round($weather['wind']['speed'] * 3.6) }} km/h</x-weather.stat>
        <x-weather.stat label="Pression">{{ $weather['main']['pressure'] }} hPa</x-weather.stat>
        <x-weather.stat label="Lever du soleil">{{ $localTime($weather['sys']['sunrise']) }}</x-weather.stat>
        <x-weather.stat label="Coucher du soleil">{{ $localTime($weather['sys']['sunset']) }}</x-weather.stat>
    </dl>
</section>
