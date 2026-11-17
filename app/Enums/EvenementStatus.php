<?php

namespace App\Enums;

enum EvenementStatus: string
{
    case Brouillon = 'brouillon';
    case Deposee = 'deposee';
    case EnExamen = 'en_examen';
    case Autorisee = 'autorisee';
    case Refusee = 'refusee';

    public function label(): string
    {
        return match ($this) {
            self::Brouillon => 'Brouillon',
            self::Deposee   => 'Déposée',
            self::EnExamen  => 'En cours d\'examen',
            self::Autorisee => 'Autorisée',
            self::Refusee   => 'Refusée',
        };
    }

    /** Statuts que l'organisateur peut choisir lui-même */
    public static function organizerChoices(): array
    {
        return [self::Brouillon, self::Deposee];
    }

    /** Statuts des dossiers déposés (tout sauf le brouillon) */
    public static function submitted(): array
    {
        return [self::Deposee, self::EnExamen, self::Autorisee, self::Refusee];
    }

    public function organizerCanSetStatus(): bool
    {
        return in_array($this, self::organizerChoices(), true);
    }
}