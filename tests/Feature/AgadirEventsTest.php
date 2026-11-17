<?php

use App\Enums\UserRole;
use App\Models\Evenement;
use App\Models\User;

function userWithRole(string $role): User
{
    $user = User::factory()->create();
    $user->role = UserRole::from($role);
    $user->save();

    return $user;
}

function makeEvent(User $owner, array $override = []): Evenement
{
    return $owner->evenements()->create(array_merge([
        'title'                 => 'Festival de la Corniche',
        'type'                  => 'festival',
        'neighborhood'          => 'Corniche',
        'description'           => 'Festival de musique',
        'expected_participants' => 500,
        'start_date'            => now()->addDays(20)->toDateString(),
        'end_date'              => now()->addDays(22)->toDateString(),
        'status'                => 'brouillon',
        'priority'              => 'moyenne',
    ], $override));
}

test('un invité est redirigé vers la connexion', function () {
    $this->get(route('evenements.index'))->assertRedirect(route('login'));
});

test('l\'inscription ne permet pas de choisir son rôle', function () {
    $this->post(route('register'), [
        'name'                  => 'Zak',
        'email'                 => 'zak@test.com',
        'password'              => 'password123',
        'password_confirmation' => 'password123',
        'role'                  => 'admin',
    ]);

    expect(User::where('email', 'zak@test.com')->first()->role->value)->toBe('organisateur');
});

test('une demande valide est créée, une invalide est refusée', function () {
    $user = userWithRole('organisateur');

    $this->actingAs($user)->post(route('evenements.store'), [
        'title' => 'Marché de Founty', 'type' => 'marche', 'neighborhood' => 'Founty',
        'description' => 'Marché ambulant', 'expected_participants' => 200,
        'start_date' => '2026-12-01', 'end_date' => '2026-12-02',
        'priority' => 'haute', 'status' => 'deposee',
    ])->assertRedirect();

    $this->assertDatabaseHas('evenements', ['user_id' => $user->id, 'title' => 'Marché de Founty']);

    $this->actingAs($user)->post(route('evenements.store'), [
        'title' => '', 'type' => 'inconnu', 'status' => 'autorisee',
        'start_date' => '2026-12-05', 'end_date' => '2026-12-01',
    ])->assertSessionHasErrors(['title', 'type', 'status', 'end_date']);
});

test('un organisateur ne peut pas voir la demande d\'un autre', function () {
    $evenement = makeEvent(userWithRole('organisateur'), ['status' => 'deposee']);

    $this->actingAs(userWithRole('organisateur'))
        ->get(route('evenements.show', $evenement))
        ->assertForbidden();
});

test('un organisateur ne peut pas accéder aux pages réservées', function () {
    $org = userWithRole('organisateur');

    $this->actingAs($org)->get(route('dossiers.index'))->assertForbidden();
    $this->actingAs($org)->get(route('supervision.index'))->assertForbidden();
    $this->actingAs($org)->get(route('users.index'))->assertForbidden();
});

test('un agent voit les dossiers déposés mais pas les brouillons', function () {
    $owner = userWithRole('organisateur');
    $depose = makeEvent($owner, ['title' => 'Festival déposé', 'status' => 'deposee']);
    $brouillon = makeEvent($owner, ['title' => 'Projet brouillon']);
    $agent = userWithRole('agent');

    $this->actingAs($agent)->get(route('evenements.show', $depose))->assertOk();
    $this->actingAs($agent)->get(route('evenements.show', $brouillon))->assertForbidden();
    $this->actingAs($agent)->get(route('dossiers.index'))
        ->assertOk()
        ->assertSee('Festival déposé')
        ->assertDontSee('Projet brouillon');
});

test('un agent donne un avis, pas un organisateur', function () {
    $owner = userWithRole('organisateur');
    $evenement = makeEvent($owner, ['status' => 'deposee']);
    $etape = $evenement->etapes()->create(['type' => 'autorite_locale', 'scheduled_at' => now()->addDays(3)]);

    $this->actingAs($owner)
        ->patch(route('etapes.avis', $etape), ['result' => 'favorable'])
        ->assertForbidden();

    $this->actingAs(userWithRole('agent'))
        ->patch(route('etapes.avis', $etape), ['result' => 'favorable', 'avis_notes' => 'RAS'])
        ->assertRedirect();

    expect($etape->fresh()->result->value)->toBe('favorable');
    expect($evenement->fresh()->status->value)->toBe('en_examen');
});

test('seul l\'admin décide, et seulement après un avis', function () {
    $evenement = makeEvent(userWithRole('organisateur'), ['status' => 'deposee']);
    $agent = userWithRole('agent');
    $admin = userWithRole('admin');

    // Aucun avis rendu : même l'admin est refusé
    $this->actingAs($admin)
        ->patch(route('evenements.decision', $evenement), ['decision' => 'autorisee'])
        ->assertForbidden();

    $evenement->etapes()->create(['type' => 'autorite_locale', 'scheduled_at' => now(), 'result' => 'favorable']);

    $this->actingAs($agent)
        ->patch(route('evenements.decision', $evenement), ['decision' => 'autorisee'])
        ->assertForbidden();

    $this->actingAs($admin)
        ->patch(route('evenements.decision', $evenement), ['decision' => 'autorisee'])
        ->assertRedirect();

    expect($evenement->fresh()->status->value)->toBe('autorisee');
});

test('l\'archivage n\'est possible que pour une demande terminée', function () {
    $owner = userWithRole('organisateur');
    $enCours = makeEvent($owner, ['status' => 'deposee']);
    $autorisee = makeEvent($owner, ['status' => 'autorisee']);

    $this->actingAs($owner)->patch(route('evenements.archive', $enCours))->assertForbidden();
    $this->actingAs($owner)->patch(route('evenements.archive', $autorisee))->assertRedirect();
    $this->assertSoftDeleted($autorisee);

    $this->actingAs($owner)->patch(route('evenements.restore', $autorisee->id))->assertRedirect();
    $this->assertNotSoftDeleted($autorisee);
});

test('un admin change un rôle, mais pas le sien', function () {
    $admin = userWithRole('admin');
    $user = userWithRole('organisateur');

    $this->actingAs($admin)->patch(route('users.role', $user), ['role' => 'agent'])->assertRedirect();
    expect($user->fresh()->role->value)->toBe('agent');

    $this->actingAs($admin)->patch(route('users.role', $admin), ['role' => 'organisateur'])->assertForbidden();
    $this->actingAs($user)->patch(route('users.role', $admin), ['role' => 'organisateur'])->assertForbidden();
});