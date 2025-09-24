<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SalleSeeder extends Seeder
{
    public function run()
    {
        // Récupérer l'id de la bibliothèque centrale
        $bibliotheque = \DB::table('libraries')->where('email', 'contact@bibliotheque-centrale.fr')->first();
        $bibliotheque_id = $bibliotheque ? $bibliotheque->id : null;

        DB::table('salles')->insert([
            ['name' => 'Salle 1', 'bibliotheque_id' => $bibliotheque_id],
            ['name' => 'Salle 2', 'bibliotheque_id' => $bibliotheque_id],
            ['name' => 'Salle 3', 'bibliotheque_id' => $bibliotheque_id],
        ]);
    }
}
