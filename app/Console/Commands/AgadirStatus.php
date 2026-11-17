<?php

namespace App\Console\Commands;

use App\Models\Etape;
use App\Models\Evenement;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class AgadirStatus extends Command
{
    protected $signature = 'agadir:status';

    protected $description = 'Affiche la base utilisée, les comptes de démonstration et le nombre de données';

    public function handle(): int
    {
        $expected = [
            'admin@agadir.test' => 'admin',
            'agent@agadir.test' => 'agent',
            'org@agadir.test'   => 'organisateur',
            'org2@agadir.test'  => 'organisateur',
        ];

        $rows = [];
        $missing = 0;

        foreach ($expected as $email => $role) {
            $user = User::where('email', $email)->first();
            $ok = $user && $user->role->value === $role;

            $missing += $ok ? 0 : 1;
            $rows[] = [$email, $role, $user?->role->value ?? '-', $ok ? 'OK' : 'MANQUANT'];
        }

        $this->line('Base utilisée : <info>'.DB::connection()->getDatabaseName().'</info>');
        $this->table(['Compte', 'Rôle attendu', 'Rôle en base', 'État'], $rows);
        $this->line('Utilisateurs : '.User::count());
        $this->line('Demandes     : '.Evenement::withTrashed()->count());
        $this->line('Étapes       : '.Etape::count());

        if ($missing > 0) {
            $this->error("{$missing} compte(s) manquant(s). Lancez : php artisan agadir:install");

            return self::FAILURE;
        }

        $this->info('Tout est en place.');

        return self::SUCCESS;
    }
}