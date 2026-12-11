<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Override;

class Track extends Model
{
    use HasFactory;

    #[Override]
    public function getRouteKeyName()
    {
        return 'uuid';
    }

    protected $fillable = [
        'uuid',
        'title',
        'artist',
        'music',
        'image',
        'display',
        'plays_count',
    ];

    /**
     * Ajouté automatiquement au JSON envoyé à Vue.
     */
    protected $appends = ['image_url'];

    /**
     * URL de la pochette :
     * - un fichier uploadé (tracks/images/...) est servi depuis /storage ;
     * - une URL complète (photo aléatoire de la factory) est utilisée telle quelle ;
     * - sans image, on prend une photo aléatoire, toujours la même pour un son donné (seed = uuid).
     */
    protected function imageUrl(): Attribute
    {
        return Attribute::get(function () {
            if (! $this->image) {
                return 'https://picsum.photos/seed/' . $this->uuid . '/600/600';
            }

            if (str_starts_with($this->image, 'http')) {
                return $this->image;
            }

            return '/storage/' . $this->image;
        });
    }

    public function playlists(): BelongsToMany
    {
        return $this->belongsToMany(Playlist::class)->withPivot('plays_count')->withTimestamps();
    }
}
