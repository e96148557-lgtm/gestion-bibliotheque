<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Library;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AgentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

    // Supprimer les données de la table libraries pour éviter les doublons (respecte les clés étrangères)
    \DB::table('libraries')->delete();

        // Créer une bibliothèque de test
        $library = Library::create([
            'name' => 'Bibliothèque Centrale',
            'email' => 'contact@bibliotheque-centrale.fr',
            'password' => Hash::make('password123'),
        ]);

        // Créer des agents avec différents rôles
        $agents = [
            [
                'name' => 'Marie Dupont',
                'email' => 'marie.dupont@bibliotheque.fr',
                'password' => Hash::make('password123'),
                'role' => 'gestionnaire_principal',
                'bibliotheque_id' => $library->id,
            ],
            [
                'name' => 'Jean Martin',
                'email' => 'jean.martin@bibliotheque.fr',
                'password' => Hash::make('password123'),
                'role' => 'charge_enregistrement',
                'bibliotheque_id' => $library->id,
            ],
            [
                'name' => 'Sophie Bernard',
                'email' => 'sophie.bernard@bibliotheque.fr',
                'password' => Hash::make('password123'),
                'role' => 'charge_emprunts',
                'bibliotheque_id' => $library->id,
            ],
            [
                'name' => 'Pierre Leroy',
                'email' => 'pierre.leroy@bibliotheque.fr',
                'password' => Hash::make('password123'),
                'role' => 'agent',
                'bibliotheque_id' => $library->id,
            ],
        ];

        foreach ($agents as $agentData) {
            User::firstOrCreate(
                ['email' => $agentData['email']],
                $agentData
            );
        }

        $this->command->info('Agents créés avec succès !');
        $this->command->info('Emails de test :');
        foreach ($agents as $agent) {
            $this->command->info("- {$agent['email']} (mot de passe: password123)");
        }
    }
}



















