<?php

namespace App\Http\Controllers;

use App\Services\WeatherService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show the current weather of the searched place.
     */
    public function __invoke(Request $request, WeatherService $weatherService): View
    {
        $search = $request->input('place') ?? 'Paris';
        $place = $weatherService->getCoordinates($search);
        $weather = $place
            ? $weatherService->getCurrentWeather($place['latitude'], $place['longitude'])
            : null;

        return view('dashboard', [
            'search' => $search,
            // Use the geocoding name: the weather API returns the nearest district
            'weather' => $weather ? [...$weather, 'name' => $place['name']] : null,
        ]);
    }
}