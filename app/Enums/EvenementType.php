<?php

namespace App\Enums;

enum EvenementType: string
{
    case Festival = 'festival';
    case Marche = 'marche';
    case Sportif = 'sportif';
    case Culturel = 'culturel';
    case Autre = 'autre';

    public function label(): string
    {
        return match ($this) {
            self::Festival => 'Festival',
            self::Marche   => 'Marché',
            self::Sportif  => 'Manifestation sportive',
            self::Culturel => 'Événement culturel',
            self::Autre    => 'Autre',
        };
    }
}