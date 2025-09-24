<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run()
    {
        // Récupérer l'id de la bibliothèque centrale
        $bibliotheque = \DB::table('libraries')->where('email', 'contact@bibliotheque-centrale.fr')->first();
        $bibliotheque_id = $bibliotheque ? $bibliotheque->id : null;

        DB::table('categories')->insert([
            ['name' => 'Roman', 'bibliotheque_id' => $bibliotheque_id],
            ['name' => 'Science', 'bibliotheque_id' => $bibliotheque_id],
            ['name' => 'Histoire', 'bibliotheque_id' => $bibliotheque_id],
            ['name' => 'Informatique', 'bibliotheque_id' => $bibliotheque_id],
        ]);
    }
}
