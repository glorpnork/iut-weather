<?php

namespace App\Enums;

enum Unit: string
{
    case Metric = 'metric';
    case Imperial = 'imperial';
    case Standard = 'standard';

    
    //Symbol of the temperatures OpenWeather returns in this unit.
    
    public function temperatureSymbol(): string
    {
        return match ($this) {
            self::Metric => '°C',
            self::Imperial => '°F',
            self::Standard => '°K',
        };
    }
}
