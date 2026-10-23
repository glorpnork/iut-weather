<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class WeatherService
{
    protected string $apiKey;
    protected string $baseUrl;
    protected string $geoUrl;

    public function __construct()
    {
        $this->apiKey = config('services.openweather.key');
        $this->baseUrl = config('services.openweather.base_url');
        $this->geoUrl = config('services.openweather.geo_url');
    }

    public function getWeatherByCity(string $city): ?array
    {
        // Mise en cache pendant 30 minutes par ville
        return Cache::remember("weather_{$city}", 1800, function () use ($city) {
            // 1. Géocodage
            $geoResponse = Http::get("{$this->geoUrl}/direct", [
                'q' => $city,
                'limit' => 1,
                'appid' => $this->apiKey,
            ]);

            if ($geoResponse->failed() || empty($geoResponse->json())) {
                return null;
            }

            $coords = $geoResponse->json()[0];

            // 2. Météo
            $weatherResponse = Http::get("{$this->baseUrl}/weather", [
                'lat' => $coords['lat'],
                'lon' => $coords['lon'],
                'appid' => $this->apiKey,
                'units' => 'metric',
                'lang' => 'fr',
            ]);

            return $weatherResponse->successful() ? $weatherResponse->json() : null;
        });
    }
}

?>