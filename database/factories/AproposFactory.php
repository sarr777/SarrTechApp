<?php

namespace Database\Factories;

use App\Models\Apropos;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Apropos>
 */
class AproposFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'titre' => fake()->sentence(),
            'description1' => fake()->paragraph(),
            'description2' => fake()->paragraph(),
            'photo1' => 'default-avatar.jpg',
            'photo2' => 'default-avatar.jpg',
            'etat' => fake()->randomElement(['Actif', 'Inactif']),
            'user_id' => User::factory(),
        ];
    }
}
