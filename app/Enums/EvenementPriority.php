<?php

namespace App\Enums;

enum EvenementPriority: string
{
    case Basse = 'basse';
    case Moyenne = 'moyenne';
    case Haute = 'haute';

    public function label(): string
    {
        return match ($this) {
            self::Basse   => 'Basse',
            self::Moyenne => 'Moyenne',
            self::Haute   => 'Haute',
        };
    }
}