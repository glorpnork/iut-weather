<?php

namespace App\Console\Commands;

use App\Enums\Unit;
use App\Services\WeatherService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

#[Signature('weather:current
    {place : The full name of the place, e.g. "Dijon"}
    {--unit=metric : The unit to use: metric, imperial or standard}')]
#[Description('Display the current weather of a place')]
class ShowCurrentWeather extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(WeatherService $weatherService): int
    {
        // Read and check the unit option
        $unit = Unit::tryFrom($this->option('unit'));

        if ($unit === null) {
            $this->error('Unknown unit. Use metric, imperial or standard.');

            return self::FAILURE;
        }

        // Find the place
        $name = $this->argument('place');
        $place = $weatherService->getCoordinates($name);

        if ($place === null) {
            $this->error("Place \"{$name}\" not found.");

            return self::FAILURE;
        }

        // Get the weather
        $weather = $weatherService->getCurrentWeather($place['latitude'], $place['longitude'], $unit);

        if ($weather === null) {
            $this->error('OpenWeather did not answer, try again later.');

            return self::FAILURE;
        }

        // Display it
        $symbol = match ($unit) {
            Unit::Metric => '°C',
            Unit::Imperial => '°F',
            Unit::Standard => 'K',
        };

        $this->info("{$place['name']}, {$place['country']}");

        $this->table(['', 'Value'], [
            ['Conditions', Str::ucfirst($weather['weather'][0]['description'])],
            ['Temperature', round($weather['main']['temp'])." {$symbol}"],
            ['Feels like', round($weather['main']['feels_like'])." {$symbol}"],
            ['Humidity', "{$weather['main']['humidity']} %"],
        ]);

        return self::SUCCESS;
    }
}