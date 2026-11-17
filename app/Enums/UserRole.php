<?php

namespace App\Enums;

enum UserRole: string
{
    case Organisateur = 'organisateur';
    case Agent = 'agent';
    case Admin = 'admin';

    public function label(): string
    {
        return match ($this) {
            self::Organisateur => 'Organisateur',
            self::Agent        => 'Agent communal',
            self::Admin        => 'Administrateur',
        };
    }
}