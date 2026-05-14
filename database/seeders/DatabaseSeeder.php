<?php

namespace Database\Seeders;

use App\Models\Apropos;
use App\Models\Contact;
use App\Models\Newsletter;
use App\Models\ServiceRea;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        /// 1. Créer l'utilisateur principal
        // User::factory(1)->create();

        // // 2. Créer les ServiceRea
        // ServiceRea::factory(2)->create();

        // 3. Créer les Apropos
        Apropos::factory(1)->create();

        // // 4. Créer les compétences
        // Contact::factory(2)->create();

        // // 5. Créer les expériences
        // Newsletter::factory(2)->create();
    }
}
