<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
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
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'role' => 'estudiante',
            'codigo_estudiante' => fake()->unique()->numerify('##########'),
            'remember_token' => Str::random(10),
        ];
    }

    public function revisor(): static
    {
        return $this->state(fn () => ['role' => 'revisor', 'codigo_estudiante' => null]);
    }

    public function administrador(): static
    {
        return $this->state(fn () => ['role' => 'administrador', 'codigo_estudiante' => null]);
    }

}
