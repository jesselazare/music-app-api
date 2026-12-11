<?php

use App\Models\Track;

test('une musique sans image reçoit une photo aléatoire stable', function () {
    $track = Track::factory()->create(['image' => null]);

    expect($track->image_url)->toBe('https://picsum.photos/seed/' . $track->uuid . '/600/600');
});

test('une image uploadée est servie depuis /storage', function () {
    $track = Track::factory()->create(['image' => 'tracks/images/pochette.jpg']);

    expect($track->image_url)->toBe('/storage/tracks/images/pochette.jpg');
});

test('les musiques de la factory ont une photo aléatoire', function () {
    $track = Track::factory()->create();

    expect($track->image_url)->toStartWith('https://picsum.photos/seed/');
});
