<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use DB;

class CampagnesProduitsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('campagne_produit')->insert([
            [
                'campagne_id' => '3',
                'produit_id' => '1',
            ],
            [
                'campagne_id' => '3',
                'produit_id' => '2',
            ],
            [
                'campagne_id' => '3',
                'produit_id' => '5',
            ],
            [
                'campagne_id' => '3',
                'produit_id' => '6',
            ],
        ]);
    }
}
