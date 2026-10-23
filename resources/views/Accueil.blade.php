<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Météo</title>
</head>
<body>
    <h1>Prévisions météo</h1>

    <form method="GET" action="{{ route('weather.index') }}">
        <input type="text" name="city" placeholder="Ex : Lyon, Marseille..." value="{{ $city }}">
        <button type="submit">Rechercher</button>
    </form>

    <hr>

    @if($weather)
        <h2>{{ $weather['name'] }} ({{ $weather['sys']['country'] }})</h2>
        <p><strong>Température :</strong> {{ round($weather['main']['temp']) }} °C</p>
        <p><strong>Ressenti :</strong> {{ round($weather['main']['feels_like']) }} °C</p>
        <p><strong>Conditions :</strong> {{ ucfirst($weather['weather'][0]['description']) }}</p>
        <img src="https://openweathermap.org/img/wn/{{ $weather['weather'][0]['icon'] }}@2x.png" alt="Icône météo">
        <p><strong>Humidité :</strong> {{ $weather['main']['humidity'] }} %</p>
        <p><strong>Vent :</strong> {{ round($weather['wind']['speed'] * 3.6) }} km/h</p>
    @else
        <p>Impossible de trouver la météo pour cette ville. Vérifie l'orthographe ou ta clé d'API.</p>
    @endif
</body>
</html>