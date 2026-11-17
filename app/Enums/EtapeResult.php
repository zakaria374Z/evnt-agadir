<?php

namespace App\Enums;

enum EtapeResult: string
{
    case EnAttente = 'en_attente';
    case Favorable = 'favorable';
    case FavorableAvecReserves = 'favorable_reserves';
    case Defavorable = 'defavorable';

    public function label(): string
    {
        return match ($this) {
            self::EnAttente             => 'En attente',
            self::Favorable             => 'Favorable',
            self::FavorableAvecReserves => 'Favorable avec réserves',
            self::Defavorable           => 'Défavorable',
        };
    }

    /** Résultats qu'un agent peut donner */
    public static function avis(): array
    {
        return [self::Favorable, self::FavorableAvecReserves, self::Defavorable];
    }
}