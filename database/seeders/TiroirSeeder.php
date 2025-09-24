<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TiroirSeeder extends Seeder
{
    public function run()
    {
        // Récupérer l'id de la première étagère
        $etagere = \DB::table('etageres')->first();
        $etagere_id = $etagere ? $etagere->id : null;

        DB::table('tiroirs')->insert([
            ['name' => 'Tiroir A', 'etagere_id' => $etagere_id],
            ['name' => 'Tiroir B', 'etagere_id' => $etagere_id],
            ['name' => 'Tiroir C', 'etagere_id' => $etagere_id],
        ]);
    }
}
