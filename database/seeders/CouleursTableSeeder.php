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
                'nom' => 'Dark chocolate',
                'hex' => '#490206',
            ],
            [
                'nom' => 'Antiq cherry red',
                'hex' => '#971B2F',
            ],
            [
                'nom' => 'Red',
                'hex' => '#FF0000',
            ],
            [
                'nom' => 'Military green',
                'hex' => '#4B5320',
            ],
            [
                'nom' => 'Forest green',
                'hex' => '#228B22',
            ],
            [
                'nom' => 'Jade Dome',
                'hex' => '#006269',
            ],
            [
                'nom' => 'Navy ',
                'hex' => '#000080',
            ],
            [
                'nom' => 'Royal',
                'hex' => '#4169E1',
            ],
            [
                'nom' => 'Antique saphir',
                'hex' => '#56A3BF',
            ],
            [
                'nom' => 'Purple',
                'hex' => '#A020F0',
            ],
            [
                'nom' => 'Black',
                'hex' => '#000000',
            ],
            [
                'nom' => 'Dark heather',
                'hex' => '#3F4443',
            ],
        ]);
    }
}
