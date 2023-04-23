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
    //      Périodes de sondage
    //      En cours
    //      Terminées

    public function run()
    {
        DB::table('campagnes')->insert([
            [
                'nom' => 'Chandails/Kangourous A2022',
                'nb_max' => 2,
                'date_publication' => '2022-10-01',
                'date_sondage' => '2022-10-15',
                'date_fin' => '2022-04-15',
                'etat' => 'Terminées',
            ],
            [
                'nom_campagne' => 'Kangourous A2021',
                'nb_max' => 2,
                'date_publication' => '2022-10-01',
                'date_sondage' => '2021-10-15',
                'date_fin' => '2021-04-15',
                'etat' => 'Terminées',
            ],
            [
                'nom_campagne' => 'Rat',
                'nb_max' => 2,
                'date_publication' => '2077-07-07',
                'date_sondage' => '2077-07-021',
                'date_fin' => '2077-08-07',
                'etat' => 'Périodes de sondage',
            ],
        ]);
    }
}



    

