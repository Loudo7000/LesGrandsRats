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
        DB::table('paniers')->insert([
            [
                'grandeur' => 'X-large',
                'quantite' => '1',
                'produit_id' => '1',
                'couleur_id' => '1',
                'campagne_id' => '3',
                'user_id' => '7',
            ],
            [
                'grandeur' => 'X-large',
                'quantite' => '2',
                'produit_id' => '1',
                'couleur_id' => '1',
                'campagne_id' => '3',
                'user_id' => '7',
<<<<<<<< Updated upstream:database/seeders/ItemsCommandesTableSeeder.php
            ],            [
                'grandeur' => 'X-large',
                'quantite' => '3',
                'produit_id' => '1',
                'couleur_id' => '1',
                'campagne_id' => '3',
                'user_id' => '7',
            ],            [
========
            ],
            [
>>>>>>>> Stashed changes:database/seeders/PaniersTableSeeder.php
                'grandeur' => 'X-large',
                'quantite' => '3',
                'produit_id' => '1',
                'couleur_id' => '1',
                'campagne_id' => '3',
                'user_id' => '7',
            ],
            [
                'grandeur' => 'X-large',
                'quantite' => '1',
                'produit_id' => '1',
                'couleur_id' => '1',
                'campagne_id' => '3',
                'user_id' => '6',
            ],
            
        ]);
    }
}
