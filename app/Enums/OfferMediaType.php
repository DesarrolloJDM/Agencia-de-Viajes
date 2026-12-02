<?php

namespace App\Enums;

enum OfferMediaType: string
{
    case Image = 'image';
    case YouTube = 'youtube';

    public function label(): string
    {
        return match ($this) {
            self::Image => 'Imagen',
            self::YouTube => 'Video de YouTube',
        };
    }
}