<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'username' => fake()->unique()->userName(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            'avatar_path' => null,
            'bio' => fake()->optional()->sentence(12),
            'website_url' => fake()->optional()->url(),
            'instagram_handle' => fake()->optional()->userName(),
            'role' => fake()->randomElement(['member', 'member', 'admin']),
            'status' => 'active',
            'country_code' => fake()->optional()->countryCode(),
            'last_login_at' => now()->subDays(rand(0, 30)),
            'login_count' => rand(0, 120),
            'banned_at' => null,
            'banned_reason' => null,
            'banned_by_id' => null,
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'admin',
        ]);
    }

    public function banned(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'banned',
            'banned_at' => now()->subDay(),
            'banned_reason' => 'Pelanggaran pedoman komunitas',
        ]);
    }
}
