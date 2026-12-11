<?php

use App\Models\ApiKey;
use App\Models\Playlist;
use App\Models\Track;
use App\Models\User;

test('une requête sans clé API est refusée', function () {
    $this->getJson('/api/playlists')->assertUnauthorized();
});

test('une requête avec une mauvaise clé est refusée', function () {
    ApiKey::factory()->withPlainKey('mk_bonne-cle')->create();

    $this->getJson('/api/playlists', ['x-api-key' => 'mk_mauvaise-cle'])
        ->assertUnauthorized();
});

test('le hash stocké en base ne peut pas servir de clé', function () {
    $apiKey = ApiKey::factory()->withPlainKey('mk_secret')->create();

    $this->getJson('/api/playlists', ['x-api-key' => $apiKey->key])
        ->assertUnauthorized();
});

test('une clé valide renvoie uniquement les playlists de son propriétaire avec leurs musiques', function () {
    $user = User::factory()->create();
    ApiKey::factory()->for($user)->withPlainKey('mk_secret')->create();

    $tracks = Track::factory()->count(2)->create();
    $playlist = Playlist::factory()->for($user)->create(['title' => 'Ma playlist']);
    $playlist->tracks()->attach($tracks);

    Playlist::factory()->create(['title' => 'Playlist d’un autre']);

    $this->getJson('/api/playlists', ['x-api-key' => 'mk_secret'])
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.title', 'Ma playlist')
        ->assertJsonCount(2, 'data.0.tracks');
});
