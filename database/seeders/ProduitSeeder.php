<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use DB;

class ProduitSeeder extends Seeder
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
                    'nom_produit' => 'Kangourou'
                ],
                [
                    'nom_produit' => 'Casquette'
                ],
                [
                    'nom_produit' => 'T-shirt'
                ],
            ]);
            
    }
}
