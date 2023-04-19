<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use DB;

class UsersTableSeeder extends Seeder
{
    
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('users')->insert([
            [
                'nom_user' => 'Super Admin',
                'email' => 'NULL',
                'password' => Hash::make('superat'),
                'droit' => 'su',
            ],
            [
                'nom_user' => 'Fabrice Déhoulé',
                'email' => 'fabrice.dehoule@cegeptr.qc.ca',
                'password' => Hash::make('rat1'),
                'droit' => 'admin',
            ],
            [
                'nom_user' => 'François Jacob',
                'email' => 'françois.jacob@cegeptr.qc.ca',
                'password' => Hash::make('rat2'),
                'droit' => 'admin',
            ],
            [
                'nom_user' => 'Shany-Jonathan Carle',
                'email' => 'shany-jonathan.carle@cegeptr.qc.ca',
                'password' => Hash::make('rat3'),
                'droit' => 'admin',
            ],
            [
                'nom_user' => 'Ludovic Vendette',
                'email' => 'ludovic.vendette.01@edu.cegeptr.qc.ca',
                'password' =>Hash::make('Deaurat'),
                'droit' => 'client',
            ],
            [
                'nom_user' => 'Maxime Lebrun',
                'email' => 'maxime.lebrun.01@edu.cegeptr.qc.ca',
                'password' => Hash::make('aykaramba'),
                'droit' => 'client',
            ],
            [
                'nom_user' => 'Alexandre Carle',
                'email' => 'alexandre.carle.01@edu.cegeptr.qc.ca',
                'password' => Hash::make('ratrat'),
                'droit' => 'client',
            ],
        ]);
    }
}
/*
    User : id_user, nom_user, email, password, droit
*/