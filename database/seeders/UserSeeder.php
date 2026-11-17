<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            ['Administrateur', 'admin@agadir.test', UserRole::Admin],
            ['Agent communal', 'agent@agadir.test', UserRole::Agent],
            ['Association Souss Culture', 'org@agadir.test', UserRole::Organisateur],
            ['Club Sportif Anza', 'org2@agadir.test', UserRole::Organisateur],
        ];

        foreach ($accounts as [$name, $email, $role]) {
            $user = User::firstOrCreate(
                ['email' => $email],
                ['name' => $name, 'password' => 'password']
            );

            $user->forceFill(['role' => $role])->save(); // "role" n'est pas fillable
        }
    }
}