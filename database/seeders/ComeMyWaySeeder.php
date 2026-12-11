<?php

namespace Database\Seeders;

use App\Models\Track;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class ComeMyWaySeeder extends Seeder
{
    /**
     * Ajoute le son « Come My Way » avec son mp3 et sa pochette.
     * Les fichiers sources sont dans database/seeders/files/ et sont copiés
     * dans storage/app/public (accessible via /storage après php artisan storage:link).
     */
    public function run(): void
    {
        $uuid = 'trk-come-my-way';
        $musicPath = 'tracks/musics/' . $uuid . '.mp3';
        $imagePath = 'tracks/images/' . $uuid . '.jpg';

        Storage::disk('public')->put($musicPath, file_get_contents(database_path('seeders/files/come-my-way.mp3')));
        Storage::disk('public')->put($imagePath, file_get_contents(database_path('seeders/files/come-my-way.jpg')));

        Track::updateOrCreate(
            ['uuid' => $uuid],
            [
                'title' => 'Come My Way',
                'artist' => 'Beri Boys Club ft Kaen',
                'music' => $musicPath,
                'image' => $imagePath,
                'display' => true,
                'plays_count' => 0,
            ],
        );
    }
}
