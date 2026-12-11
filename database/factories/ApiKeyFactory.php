<?php

namespace Database\Factories;

use App\Models\ApiKey;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ApiKey>
 */
class ApiKeyFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => fake()->words(2, true),
            'key' => ApiKey::hashKey(ApiKey::generatePlainKey()),
        ];
    }

    /** Fixe une clé en clair connue (utile dans les tests). */
    public function withPlainKey(string $plainKey): static
    {
        return $this->state(fn () => ['key' => ApiKey::hashKey($plainKey)]);
    }
}
