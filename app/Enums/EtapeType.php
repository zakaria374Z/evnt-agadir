<?php

namespace App\Enums;

enum EtapeType: string
{
    case Depot = 'depot';
    case AutoriteLocale = 'autorite_locale';
    case ProtectionCivile = 'protection_civile';
    case VisiteSite = 'visite_site';
    case DecisionCommune = 'decision_commune';

    public function label(): string
    {
        return match ($this) {
            self::Depot            => 'Dépôt du dossier',
            self::AutoriteLocale   => 'Avis de l\'autorité locale',
            self::ProtectionCivile => 'Avis de la protection civile',
            self::VisiteSite       => 'Visite du site',
            self::DecisionCommune  => 'Décision de la commune',
        };
    }
}