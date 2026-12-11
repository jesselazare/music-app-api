<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class ApiKey extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'key'];

    // La clé (même hashée) ne sort jamais du serveur.
    protected $hidden = ['key'];

    protected static function booted(): void
    {
        static::creating(function (ApiKey $apiKey) {
            $apiKey->uuid ??= 'key-'.Str::uuid();
        });
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Génère une clé aléatoire en clair (affichée une seule fois). */
    public static function generatePlainKey(): string
    {
        return 'mk_'.Str::random(48);
    }

    /** Hash déterministe : permet de retrouver la clé en base à partir du header. */
    public static function hashKey(string $plainKey): string
    {
        return hash('sha256', $plainKey);
    }

    public static function findByPlainKey(string $plainKey): ?self
    {
        return static::where('key', static::hashKey($plainKey))->first();
    }
}
