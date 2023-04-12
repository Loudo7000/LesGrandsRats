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
                'nom_couleur' => 'Dark chocolate',
                'hex' => '#490206',
            ],
            [
                'nom_couleur' => 'Antiq cherry red',
                'hex' => '#971B2F',
            ],
            [
                'nom_couleur' => 'Red',
                'hex' => '#FF0000',
            ],
            [
                'nom_couleur' => 'Military green',
                'hex' => '#4B5320',
            ],
            [
                'nom_couleur' => 'Forest green',
                'hex' => '#228B22',
            ],
            [
                'nom_couleur' => 'Jade Dome',
                'hex' => '#006269',
            ],
            [
                'nom_couleur' => 'Navy ',
                'hex' => '#000080',
            ],
            [
                'nom_couleur' => 'Royal',
                'hex' => '#4169E1',
            ],
            [
                'nom_couleur' => 'Antique saphir',
                'hex' => '#56A3BF',
            ],
            [
                'nom_couleur' => 'Purple',
                'hex' => '#56A3BF',
            ],
            [
                'nom_couleur' => 'Black',
                'hex' => '#000000',
            ],
            [
                'nom_couleur' => 'Dark heather',
                'hex' => '#3F4443',
            ],
        ]);
    }
}
