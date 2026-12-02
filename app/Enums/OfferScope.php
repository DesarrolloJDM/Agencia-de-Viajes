<?php

namespace App\Enums;

enum OfferScope: string
{
    case Domestic = 'domestic';
    case International = 'international';

    public function label(): string
    {
        return match ($this) {
            self::Domestic => 'Nacional (México)',
            self::International => 'Internacional',
        };
    }
}