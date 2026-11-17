<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class AgadirInstall extends Command
{
    protected $signature = 'agadir:install';

    protected $description = 'Recrée la base, les comptes de démonstration et les données, puis vérifie le résultat';

    public function handle(): int
    {
        if (app()->environment('production')) {
            $this->error('Commande interdite en production : elle efface toute la base.');

            return self::FAILURE;
        }

        $this->warn('La base va être entièrement recréée.');

        $this->call('migrate:fresh', ['--seed' => true]);
        $this->newLine();

        return $this->call('agadir:status');
    }
}