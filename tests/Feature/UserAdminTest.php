<?php

use App\Enums\UserRole;
use App\Models\User;

function accountWithRole(string $role): User
{
    $user = User::factory()->create();
    $user->role = UserRole::from($role);
    $user->save();

    return $user;
}

test('un admin crée un compte avec le rôle choisi', function () {
    $admin = accountWithRole('admin');

    $this->actingAs($admin)->post(route('users.store'), [
        'name'                  => 'Agent Anza',
        'email'                 => 'agent.anza@test.com',
        'role'                  => 'agent',
        'password'              => 'password123',
        'password_confirmation' => 'password123',
    ])->assertRedirect(route('users.index'));

    expect(User::where('email', 'agent.anza@test.com')->first()->role->value)->toBe('agent');
});

test('un compte invalide est refusé', function () {
    $this->actingAs(accountWithRole('admin'))->post(route('users.store'), [
        'name' => '', 'email' => 'pas-un-email', 'role' => 'superadmin',
        'password' => '123', 'password_confirmation' => '456',
    ])->assertSessionHasErrors(['name', 'email', 'role', 'password']);
});

test('un non-admin ne peut pas créer de compte', function () {
    $payload = [
        'name' => 'X', 'email' => 'x@test.com', 'role' => 'admin',
        'password' => 'password123', 'password_confirmation' => 'password123',
    ];

    foreach (['organisateur', 'agent'] as $role) {
        $user = accountWithRole($role);

        $this->actingAs($user)->get(route('users.create'))->assertForbidden();
        $this->actingAs($user)->post(route('users.store'), $payload)->assertForbidden();
    }

    expect(User::where('email', 'x@test.com')->exists())->toBeFalse();
});