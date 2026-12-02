<?php

namespace App\Http\Controllers;

use App\Services\WeatherService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WeatherController extends Controller
{
    public function index(Request $request, WeatherService $weatherService): View
    {
        $city = $request->input('city') ?? 'Paris';
        $place = $weatherService->getCoordinates($city);
        $weather = $place
            ? $weatherService->getCurrentWeather($place['latitude'], $place     ['longitude'])
            : null;

        return view('Accueil', [
            'city' => $city,
            // Temporary: show the geocoding name until the dashboard (step 3)
            'weather' => $weather ? [...$weather, 'name' => $place['name']] : null,
        ]);
    }
}