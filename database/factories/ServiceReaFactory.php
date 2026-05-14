<?php

namespace Database\Factories;

use App\Models\ServiceRea;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ServiceRea>
 */
class ServiceReaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $technologie = [
            'PHP', 'Laravel', 'MySQL',
            'JavaScript', 'Vue.js', 'Node.js',
            'React', 'TypeScript',
            'Flutter', 'Dart',
            'Python', 'Django',
        ];

        // Tableau des catégories
        $nom = [
            "Application web",
            "Site vitrine",
            "Site E-commerce",
            "Application mobile",
            "Api Rest",
            "Porfolio",
            "Design",
            "Application desktop",
        ];

        return [
            'nom' => fake()->randomElement($nom),
            'description' => fake()->paragraph(),
            'photo1' => 'default-avatar.jpg',
            'photo2' => 'default-avatar.jpg',
            'date' => fake()->date(),
            'type' => fake()->randomElement(['Realisation', 'Service']),
            'technologie' => fake()->randomElement($technologie),
            'niveau' => fake()->numberBetween(1, 100),
            'etat' => fake()->randomElement(['Actif', 'Inactif']),
            'user_id' => User::factory(),
        ];
    }
}
