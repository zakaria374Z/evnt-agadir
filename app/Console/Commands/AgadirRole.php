<?php

namespace App\Console\Commands;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Console\Command;

class AgadirRole extends Command
{
    protected $signature = 'agadir:role {email : Email du compte} {role : organisateur, agent ou admin}';

    protected $description = 'Change le rôle d\'un compte (utile pour créer le premier administrateur)';

    public function handle(): int
    {
        $role = UserRole::tryFrom($this->argument('role'));

        if (! $role) {
            $this->error('Rôle invalide. Valeurs possibles : organisateur, agent, admin.');

            return self::FAILURE;
        }

        $user = User::where('email', $this->argument('email'))->first();

        if (! $user) {
            $this->error('Aucun compte avec cet email.');

            return self::FAILURE;
        }

        $user->role = $role;
        $user->save();

        $this->info("{$user->email} a maintenant le rôle : {$role->label()}.");

        return self::SUCCESS;
    }
}