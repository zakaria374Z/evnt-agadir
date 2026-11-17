<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    /**
     * Sécurité : les tests ne doivent JAMAIS s'exécuter sur la base MySQL
     * (RefreshDatabase y supprimerait tous les comptes et toutes les données).
     */
    protected function setUpTraits()
    {
        if (config('database.default') !== 'sqlite') {
            throw new RuntimeException(
                'TESTS BLOQUES : la connexion est "'.config('database.default').'" au lieu de sqlite. '
                .'Vérifiez phpunit.xml (DB_CONNECTION=sqlite et DB_DATABASE=:memory:).'
            );
        }

        return parent::setUpTraits();
    }
}