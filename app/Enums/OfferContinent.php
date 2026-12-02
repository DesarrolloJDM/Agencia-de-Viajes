<?php

namespace App\Enums;

enum OfferContinent: string
{
    case Africa = 'africa';
    case America = 'america';
    case Asia = 'asia';
    case Europe = 'europe';
    case Oceania = 'oceania';

    public function label(): string
    {
        return match ($this) {
            self::Africa => 'África',
            self::America => 'América',
            self::Asia => 'Asia',
            self::Europe => 'Europa',
            self::Oceania => 'Oceanía',
        };
    }
}