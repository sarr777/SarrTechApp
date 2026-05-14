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
        $poste = [
            'Développeur Full Stack', 'Développeur Backend', 'Développeur Frontend',
            'Chef de projet', 'Analyste programmeur', 'Développeur Mobile',
            'DevOps Engineer', 'Data Analyst', 'UI/UX Designer'
        ];

        return [
            'nom' => 'Talla Sarr',
            'adresse' => 'Artillerie, Louga, Sénégal',
            'description' => fake()->paragraph(),
            'photo1' => 'default-avatar.jpg',
            'photo2' => 'default-avatar.jpg',
            'tel1' => '+221 781792058',
            'tel2' => '+221 769975547',
            'email' => 'sarrpro9@gmail.com',
            'password' => static::$password ??= Hash::make('Sarr2026'),
            'role' => 'Admin',
            'poste' => fake()->randomElement($poste),
            'etat' => fake()->randomElement(['Actif', 'Inactif']),
            'email_verified_at' => now(),
            'remember_token' => Str::random(10),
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
}
