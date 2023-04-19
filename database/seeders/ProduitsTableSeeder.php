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
                'nom_produit' => 'Kangourou',
                'taille_dispo' => '1',
            ],
            [
                'nom_produit' => 'Casquette',
                'taille_dispo' => '0',
            ],
            [
                'nom_produit' => 'T-shirt',
                'taille_dispo' => '1',
            ],
        ]);
    }
}
