<?php

use App\Models\ApiKey;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('un invité ne peut pas voir les clés API', function () {
    $this->get(route('api-keys.index'))->assertRedirect(route('login'));
});

test('un user ne voit que ses propres clés', function () {
    $user = User::factory()->create();
    ApiKey::factory()->for($user)->create(['name' => 'Ma clé']);
    ApiKey::factory()->create(['name' => 'Clé d’un autre']);

    $this->actingAs($user)
        ->get(route('api-keys.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('ApiKeys/Index')
            ->has('apiKeys', 1)
            ->where('apiKeys.0.name', 'Ma clé')
            ->missing('apiKeys.0.key'));
});

test('une clé créée est affichée une seule fois et stockée hashée', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('api-keys.store'), ['name' => 'Mon script'])
        ->assertRedirect(route('api-keys.index'))
        ->assertSessionHas('newKey');

    $plainKey = session('newKey')['key'];
    $apiKey = $user->apiKeys()->first();

    expect($apiKey->name)->toBe('Mon script')
        ->and($apiKey->key)->not->toBe($plainKey)
        ->and($apiKey->key)->toBe(hash('sha256', $plainKey))
        ->and($apiKey->uuid)->toStartWith('key-');
});

test('le nom est obligatoire', function () {
    $this->actingAs(User::factory()->create())
        ->post(route('api-keys.store'), ['name' => ''])
        ->assertSessionHasErrors('name');
});

test('un user peut renommer sa clé', function () {
    $user = User::factory()->create();
    $apiKey = ApiKey::factory()->for($user)->create();
    $hash = $apiKey->key;

    $this->actingAs($user)
        ->put(route('api-keys.update', $apiKey), ['name' => 'Nouveau nom'])
        ->assertRedirect(route('api-keys.index'));

    $apiKey->refresh();
    expect($apiKey->name)->toBe('Nouveau nom')
        ->and($apiKey->key)->toBe($hash);
});

test('un user peut supprimer sa clé', function () {
    $user = User::factory()->create();
    $apiKey = ApiKey::factory()->for($user)->create();

    $this->actingAs($user)
        ->delete(route('api-keys.destroy', $apiKey))
        ->assertRedirect(route('api-keys.index'));

    $this->assertModelMissing($apiKey);
});

test('un user ne peut pas toucher la clé d’un autre', function () {
    $user = User::factory()->create();
    $apiKey = ApiKey::factory()->create(['name' => 'Pas à moi']);

    $this->actingAs($user)
        ->put(route('api-keys.update', $apiKey), ['name' => 'Piratée'])
        ->assertForbidden();

    $this->actingAs($user)
        ->delete(route('api-keys.destroy', $apiKey))
        ->assertForbidden();

    expect($apiKey->fresh()->name)->toBe('Pas à moi');
});
