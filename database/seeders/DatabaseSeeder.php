<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        // Vider la table users pour éviter les doublons
        \DB::table('users')->truncate();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Appeler les seeders pour agents, catégories, tiroirs, salles et étagères
        $this->call([
            AgentSeeder::class,
            CategorySeeder::class,
            SalleSeeder::class,
            EtagereSeeder::class,
            TiroirSeeder::class,
        ]);
    }
}
