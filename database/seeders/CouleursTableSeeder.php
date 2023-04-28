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
                'nom' => 'template',
                'hex' => '#000000',
                'etat' => 'template'
            ],
            [
                'nom' => 'Dark chocolate',
                'hex' => '#490206',
                'etat' => 'couleur'
            ],
            [
                'nom' => 'Antiq cherry red',
                'hex' => '#971B2F',
                'etat' => 'couleur'
            ],
            [
                'nom' => 'Red',
                'hex' => '#FF0000',
                'etat' => 'couleur'
            ],
            [
                'nom' => 'Military green',
                'hex' => '#4B5320',
                'etat' => 'couleur'
            ],
            [
                'nom' => 'Forest green',
                'hex' => '#228B22',
                'etat' => 'couleur'
            ],
            [
                'nom' => 'Jade Dome',
                'hex' => '#006269',
                'etat' => 'couleur'
            ],
            [
                'nom' => 'Navy ',
                'hex' => '#000080',
                'etat' => 'couleur'
            ],
            [
                'nom' => 'Royal',
                'hex' => '#4169E1',
                'etat' => 'couleur'
            ],
            [
                'nom' => 'Antique saphir',
                'hex' => '#56A3BF',
                'etat' => 'couleur'
            ],
            [
                'nom' => 'Purple',
                'hex' => '#A020F0',
                'etat' => 'couleur'
            ],
            [
                'nom' => 'Black',
                'hex' => '#000000',
                'etat' => 'couleur'
            ],
            [
                'nom' => 'Dark heather',
                'hex' => '#3F4443',
                'etat' => 'couleur'
            ],
        ]);
    }
}
