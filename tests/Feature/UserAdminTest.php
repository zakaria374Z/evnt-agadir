<?php

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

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

test('un non-admin ne peut ni créer ni gérer un compte', function () {
    $target = accountWithRole('organisateur');

    foreach (['organisateur', 'agent'] as $role) {
        $user = accountWithRole($role);

        $this->actingAs($user)->get(route('users.create'))->assertForbidden();
        $this->actingAs($user)->get(route('users.edit', $target))->assertForbidden();
        $this->actingAs($user)->patch(route('users.block', $target))->assertForbidden();
        $this->actingAs($user)->patch(route('users.password', $target), [
            'password' => 'password123', 'password_confirmation' => 'password123',
        ])->assertForbidden();
        $this->actingAs($user)->put(route('users.update', $target), [
            'name' => 'X', 'email' => 'x@test.com', 'role' => 'admin',
        ])->assertForbidden();
    }

    expect($target->fresh()->role->value)->toBe('organisateur');
});

test('un admin bloque puis débloque un compte', function () {
    $admin = accountWithRole('admin');
    $user = accountWithRole('agent');

    $this->actingAs($admin)->patch(route('users.block', $user))->assertRedirect();
    expect($user->fresh()->isBlocked())->toBeTrue();

    $this->actingAs($admin)->patch(route('users.block', $user))->assertRedirect();
    expect($user->fresh()->isBlocked())->toBeFalse();
});

test('un admin ne peut pas bloquer ni modifier son propre compte', function () {
    $admin = accountWithRole('admin');

    $this->actingAs($admin)->patch(route('users.block', $admin))->assertForbidden();
    $this->actingAs($admin)->get(route('users.edit', $admin))->assertForbidden();
});

test('un compte bloqué est déconnecté et ne peut plus accéder', function () {
    $user = accountWithRole('organisateur');

    $this->actingAs($user)->get(route('evenements.index'))->assertOk();

    $user->blocked_at = now();
    $user->save();

    $this->actingAs($user)->get(route('evenements.index'))
        ->assertRedirect(route('login'))
        ->assertSessionHasErrors('email');
});

test('un admin change le mot de passe d\'un compte', function () {
    $admin = accountWithRole('admin');
    $user = accountWithRole('organisateur');

    $this->actingAs($admin)->patch(route('users.password', $user), [
        'password'              => 'nouveau-mdp-123',
        'password_confirmation' => 'nouveau-mdp-123',
    ])->assertRedirect();

    expect(Hash::check('nouveau-mdp-123', $user->fresh()->password))->toBeTrue();

    $this->actingAs($admin)->patch(route('users.password', $user), [
        'password'              => 'court',
        'password_confirmation' => 'autre',
    ])->assertSessionHasErrors('password');
});

test('la remarque de l\'admin s\'affiche dans le compte de l\'utilisateur', function () {
    $admin = accountWithRole('admin');
    $user = accountWithRole('organisateur');

    $this->actingAs($admin)->put(route('users.update', $user), [
        'name'       => $user->name,
        'email'      => $user->email,
        'role'       => 'organisateur',
        'admin_note' => 'Merci de compléter votre dossier avant le 20.',
    ])->assertRedirect();

    $this->actingAs($user->fresh())->get(route('evenements.index'))
        ->assertOk()
        ->assertSee('Remarque de l\'administrateur', false)
        ->assertSee('Merci de compléter votre dossier avant le 20.');

    // Remarque vide : elle disparaît
    $this->actingAs($admin)->put(route('users.update', $user), [
        'name' => $user->name, 'email' => $user->email, 'role' => 'organisateur', 'admin_note' => '',
    ])->assertRedirect();

    $this->actingAs($user->fresh())->get(route('evenements.index'))
        ->assertDontSee('Merci de compléter votre dossier avant le 20.');
});

test('un admin modifie le nom, l\'email et le rôle d\'un compte', function () {
    $admin = accountWithRole('admin');
    $user = accountWithRole('organisateur');

    $this->actingAs($admin)->put(route('users.update', $user), [
        'name' => 'Nouveau Nom', 'email' => 'nouveau@test.com', 'role' => 'agent', 'admin_note' => null,
    ])->assertRedirect();

    $user = $user->fresh();
    expect($user->name)->toBe('Nouveau Nom')
        ->and($user->email)->toBe('nouveau@test.com')
        ->and($user->role->value)->toBe('agent');
});