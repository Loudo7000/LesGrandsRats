<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use DB;

class CouleursTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('couleurs')->insert([
            [
                'nom_couleur' => 'Black',
                'rgb' => '0, 0, 0',
            ],
            [
                'nom_couleur' => 'Antiq cherry red',
                'rgb' => '151, 27, 47',
            ],
            [
                'nom_couleur' => 'Navy ',
                'rgb' => '0,0,128',
            ],
            [
                'nom_couleur' => 'Purple',
                'rgb' => '160,32,240',
            ],
            [
                'nom_couleur' => 'Royal',
                'rgb' => '65,105,225',
            ],
            [
                'nom_couleur' => 'Military green',
                'rgb' => '75,83,32',
            ],
            [
                'nom_couleur' => 'Forest green',
                'rgb' => '34,139,34',
            ],
            [
                'nom_couleur' => 'Dark heather',
                'rgb' => '63, 68, 67',
            ],
        ]);
    }
}
