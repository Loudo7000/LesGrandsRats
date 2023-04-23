<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use DB;


class ProduitsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('produits')->insert([
            [
                'nom' => 'Kangourou',
                'taille_dispo' => '1',
                'couleur_id' => '1',
            ],
            [
                'nom' => 'Kangourou',
                'taille_dispo' => '1',
                'couleur_id' => '2',
            ],
            [
                'nom' => 'Kangourou',
                'taille_dispo' => '1',
                'couleur_id' => '3',
            ],
            [
                'nom' => 'Kangourou',
                'taille_dispo' => '1',
                'couleur_id' => '4',
            ],
            [
                'nom' => 'Kangourou',
                'taille_dispo' => '1',
                'couleur_id' => '5',
            ],
            [
                'nom' => 'Kangourou',
                'taille_dispo' => '1',
                'couleur_id' => '6',
            ],
            [
                'nom' => 'Kangourou',
                'taille_dispo' => '1',
                'couleur_id' => '7',
            ],
            [
                'nom' => 'Kangourou',
                'taille_dispo' => '1',
                'couleur_id' => '8',
            ],
            [
                'nom' => 'Kangourou',
                'taille_dispo' => '1',
                'couleur_id' => '9',
            ],
            [
                'nom' => 'Kangourou',
                'taille_dispo' => '1',
                'couleur_id' => '10',
            ],
            [
                'nom' => 'Kangourou',
                'taille_dispo' => '1',
                'couleur_id' => '11',
            ],
            [
                'nom' => 'Kangourou',
                'taille_dispo' => '1',
                'couleur_id' => '12',
            ],
        ]);
    }
}
