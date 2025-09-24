<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EtagereSeeder extends Seeder
{
    public function run()
    {
        // Récupérer l'id de la première salle
        $salle = \DB::table('salles')->first();
        $salle_id = $salle ? $salle->id : null;

        DB::table('etageres')->insert([
            ['name' => 'Étagère 1', 'salle_id' => $salle_id],
            ['name' => 'Étagère 2', 'salle_id' => $salle_id],
            ['name' => 'Étagère 3', 'salle_id' => $salle_id],
        ]);
    }
}
