<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use DB;

class ItemsCommandesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('itemscommandes')->insert([
            [
                'taille' => 'XL',
                'produit' => 'Kangourou',
                'quantite' => '1',
                'couleur' => 'Royal',
                'etat' => 'Non payé',
                'campagne_id' => '3',
                'user_id' => '5',
            ],
            [
                'taille' => 'XL',
                'produit' => 'Kangourou',
                'quantite' => '1',
                'couleur' => 'Rouge',
                'etat' => 'Non payé',
                'campagne_id' => '3',
                'user_id' => '5',
            ],
            [
                'taille' => 'XL',
                'produit' => 'Kangourou',
                'quantite' => '1',
                'couleur' => 'Rouge',
                'etat' => 'Non payé',
                'campagne_id' => '3',
                'user_id' => '6',
            ],
            [
                'taille' => 'XL',
                'produit' => 'Kangourou',
                'quantite' => '1',
                'couleur' => 'Rouge',
                'etat' => 'Non payé',
                'campagne_id' => '3',
                'user_id' => '6',
            ],
            [
                'taille' => 'XL',
                'produit' => 'Kangourou',
                'quantite' => '1',
                'couleur' => 'Rouge',
                'etat' => 'Non payé',
                'campagne_id' => '3',
                'user_id' => '7',
            ],
            [
                'taille' => 'XL',
                'produit' => 'Kangourou',
                'quantite' => '1',
                'couleur' => 'Rouge',
                'etat' => 'Non payé',
                'campagne_id' => '3',
                'user_id' => '7',
            ],
            [
                'taille' => 'XL',
                'produit' => 'Kangourou',
                'quantite' => '1',
                'couleur' => 'Royal',
                'etat' => 'Ramassé',
                'campagne_id' => '2',
                'user_id' => '5',
            ],
            [
                'taille' => 'm',
                'produit' => 'Kangourou',
                'quantite' => '1',
                'couleur' => 'Rouge',
                'etat' => 'Ramassé',
                'campagne_id' => '2',
                'user_id' => '5',
            ],
            [
                'taille' => 'L',
                'produit' => 'Kangourou',
                'quantite' => '1',
                'couleur' => 'Rouge',
                'etat' => 'Ramassé',
                'campagne_id' => '2',
                'user_id' => '6',
            ],
            [
                'taille' => 'XL',
                'produit' => 'Kangourou',
                'quantite' => '1',
                'couleur' => 'vert',
                'etat' => 'Ramassé',
                'campagne_id' => '2',
                'user_id' => '6',
            ],
            [
                'taille' => 'L',
                'produit' => 'Kangourou',
                'quantite' => '1',
                'couleur' => 'Royal',
                'etat' => 'Ramassé',
                'campagne_id' => '2',
                'user_id' => '7',
            ],
            [
                'taille' => 'm',
                'produit' => 'Kangourou',
                'quantite' => '1',
                'couleur' => 'vert',
                'etat' => 'Ramassé',
                'campagne_id' => '2',
                'user_id' => '7',
            ],
        ]);
    }
}
