<?php

namespace App\Services;

use App\Enums\Unit;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class WeatherService
{
    private const GEO_TTL = 60 * 60 * 24 * 7; // one week: a city does not move
    private const WEATHER_TTL = 60 * 30;      // 30 minutes

    protected string $apiKey;
    protected string $baseUrl;
    protected string $geoUrl;

    public function __construct()
    {
        $this->apiKey = config('services.openweather.key');
        $this->baseUrl = config('services.openweather.base_url');
        $this->geoUrl = config('services.openweather.geo_url');
    }

    
    // Find the coordinates of a place from its name.
    
    public function getCoordinates(string $place): ?array
    {
        return Cache::remember('openweather.geo.'.Str::slug($place), self::GEO_TTL, function () use ($place) {
            $response = Http::timeout(10)->get("{$this->geoUrl}/direct", [
                'q' => $place,
                'limit' => 1,
                'appid' => $this->apiKey,
            ]);

            $result = $response->json(0);

            if ($response->failed() || $result === null) {
                return null;
            }

            return [
                'name' => $result['local_names']['fr'] ?? $result['name'],
                'state' => $result['state'] ?? null,
                'country' => $result['country'],
                'latitude' => $result['lat'],
                'longitude' => $result['lon'],
            ];
        });
    }

    
    //  Current weather at the given coordinates.
     
    public function getCurrentWeather(float $latitude, float $longitude, Unit $unit = Unit::Metric): ?array
    {
        return $this->fetch('weather', $latitude, $longitude, $unit);
    }

    
    // Forecast every 3 hours for the next 5 days.
    
    public function getForecast(float $latitude, float $longitude, Unit $unit = Unit::Metric): ?array
    {
        return $this->fetch('forecast', $latitude, $longitude, $unit);
    }

    
    // Forecast grouped by day, with the minimum and maximum temperature of each day.
     
    public function getDailyForecast(float $latitude, float $longitude, Unit $unit = Unit::Metric): ?Collection
    {
        $forecast = $this->getForecast($latitude, $longitude, $unit);

        if ($forecast === null) {
            return null;
        }

        // Shift each UTC timestamp by the place's offset so days match its local time
        $offset = $forecast['city']['timezone'];

        return collect($forecast['list'])
            ->groupBy(fn (array $slot) => gmdate('Y-m-d', $slot['dt'] + $offset))
            ->map(fn (Collection $slots, string $date) => [
                'date' => $date,
                'min' => round($slots->min('main.temp_min')),
                'max' => round($slots->max('main.temp_max')),
            ])
            ->values();
    }

    
    // Call an OpenWeather data endpoint, cached per place and unit.
    
    private function fetch(string $endpoint, float $latitude, float $longitude, Unit $unit): ?array
    {
        $latitude = round($latitude, 4);
        $longitude = round($longitude, 4);
        $key = "openweather.{$endpoint}.{$latitude}.{$longitude}.{$unit->value}";

        return Cache::remember($key, self::WEATHER_TTL, function () use ($endpoint, $latitude, $longitude, $unit) {
            $response = Http::timeout(10)->get("{$this->baseUrl}/{$endpoint}", [
                'lat' => $latitude,
                'lon' => $longitude,
                'units' => $unit->value,
                'lang' => 'fr',
                'appid' => $this->apiKey,
            ]);

            return $response->successful() ? $response->json() : null;
        });
    }
}