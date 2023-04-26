<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use DB;

class CampagnesTableSeeder extends Seeder
{
    /**
     * 
     * 
     * Run the database seeds.
     *
     * @return void
     */

    //  États :
    //      Privé
    //      Périodes de sondage
    //      En cours
    //      Terminées

    public function run()
    {
        DB::table('campagnes')->insert([
            [
                'nom' => 'Chandails/Kangourous A2022',
                'nbmax' => 2,
                'datePublication' => '2022-10-01',
                'dateSondage' => '2022-10-15',
                'dateFin' => '2022-04-15',
                'etat' => 'Terminées',
            ],
            [
                'nom' => 'Kangourous A2021',
                'nbmax' => 2,
                'datePublication' => '2022-10-01',
                'dateSondage' => '2021-10-15',
                'dateFin' => '2021-04-15',
                'etat' => 'Terminées',
            ],
            [
                'nom' => 'Rat',
                'nbmax' => 2,
                'datePublication' => '2077-07-07',
                'dateSondage' => '2077-07-021',
                'dateFin' => '2077-08-07',
                'etat' => 'Privé',
            ],
        ]);
    }
}



    

