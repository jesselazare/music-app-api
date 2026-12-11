<?php

use App\Models\User;

test('un nouvel inscrit qui avait demandé /tracks/create arrive sur l’accueil, pas sur une 403', function () {
    // un invité clique sur "Créer une musique" : Laravel mémorise l'URL demandée
    $this->get(route('tracks.create'))->assertRedirect(route('login'));

    // il s'inscrit : Fortify le renvoie vers l'URL mémorisée...
    $this->post(route('register'), [
        'name' => 'Nouveau',
        'email' => 'nouveau@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'terms' => true,
    ])->assertRedirect(route('tracks.create'));

    // ...qui le renvoie vers l'accueil au lieu d'une erreur 403
    $this->get(route('tracks.create'))->assertRedirect(route('tracks.index'));
});

test('un non-admin ne peut pas supprimer une musique', function () {
    $track = \App\Models\Track::factory()->create();

    $this->actingAs(User::factory()->create())
        ->delete(route('tracks.destroy', $track))
        ->assertForbidden();
});

test('un admin peut ouvrir le formulaire de création', function () {
    $this->actingAs(User::factory()->create(['admin' => true]))
        ->get(route('tracks.create'))
        ->assertOk();
});
