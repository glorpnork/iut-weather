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
        $weatherData = $weatherService->getWeatherByCity($city);

        return view('Accueil', [
            'city' => $city,
            'weather' => $weatherData,
        ]);
    }
}