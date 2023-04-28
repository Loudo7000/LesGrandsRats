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
                'tailleDispo' => '1',
                'etat' => 'template',
                'couleur_id' => '1'
            ],
            [
                'nom' => 'Chandail',
                'tailleDispo' => '1',
                'etat' => 'template',
                'couleur_id' => '1'
            ],
            [
                'nom' => 'Kangourou',
                'tailleDispo' => '1',
                'etat' => 'produit',
                'couleur_id' => '4',
            ],
            [
                'nom' => 'Kangourou',
                'tailleDispo' => '1',
                'etat' => 'produit',
                'couleur_id' => '6',
            ],
            [
                'nom' => 'Kangourou',
                'tailleDispo' => '1',
                'etat' => 'produit',
                'couleur_id' => '8',
            ],
            [
                'nom' => 'Chandail',
                'tailleDispo' => '1',
                'etat' => 'produit',
                'couleur_id' => '11',
            ],
            [
                'nom' => 'Chandail',
                'tailleDispo' => '1',
                'etat' => 'produit',
                'couleur_id' => '12',
            ],
            [
                'nom' => 'Chandail',
                'tailleDispo' => '1',
                'etat' => 'produit',
                'couleur_id' => '13',
            ],
        ]);
    }
}
