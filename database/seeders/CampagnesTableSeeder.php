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
    //      Paiement
    //      Ramassage
    //      Terminées

    public function run()
    {
        DB::table('campagnes')->insert([
            [
                'nom' => 'Chandails/Kangourous A2022',
                'nbmax' => 2,
                'dateDebutSondage' => '2022-10-01',
                'dateFinSondage' => '2022-10-15',
                'dateFinCampagne' => '2022-04-15',
                'etat' => 'Terminées',
            ],
            [
                'nom' => 'Kangourous A2021',
                'nbmax' => 2,
                'dateDebutSondage' => '2022-10-01',
                'dateFinSondage' => '2021-10-15',
                'dateFinCampagne' => '2021-04-15',
                'etat' => 'Terminées',
            ],
            [
                'nom' => 'Campagne 2023',
                'nbmax' => 2,
                'dateDebutSondage' => '2077-07-07',
                'dateFinSondage' => '2077-07-021',
                'dateFinCampagne' => '2077-08-07',
                'etat' => 'Privé',
            ],
        ]);
    }
}



    

