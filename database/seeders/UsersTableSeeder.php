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
                'nom' => 'Super Admin',
                'email' => 'superat@gmail.com',
                'password' => Hash::make('superat'),
                'droit' => 'su',
            ],
            [
                'nom' => 'Fabrice Déhoulé',
                'email' => 'fabrice.dehoule@cegeptr.qc.ca',
                'password' => Hash::make('rat1'),
                'droit' => 'admin',
            ],
            [
                'nom' => 'François Jacob',
                'email' => 'françois.jacob@cegeptr.qc.ca',
                'password' => Hash::make('rat2'),
                'droit' => 'admin',
            ],
            [
                'nom' => 'Shany-Jonathan Carle',
                'email' => 'shany-jonathan.carle@cegeptr.qc.ca',
                'password' => Hash::make('rat3'),
                'droit' => 'admin',
            ],
            [
                'nom' => 'Ludovic Vendette',
                'email' => 'ludovic.vendette.01@edu.cegeptr.qc.ca',
                'password' =>Hash::make('Deaurat'),
                'droit' => 'client',
            ],
            [
                'nom' => 'Maxime Lebrun',
                'email' => 'maxime.lebrun.01@edu.cegeptr.qc.ca',
                'password' => Hash::make('aykaramba'),
                'droit' => 'client',
            ],
            [
                'nom' => 'Alexandre Carle',
                'email' => 'alexandre.carle.01@edu.cegeptr.qc.ca',
                'password' => Hash::make('ratrat'),
                'droit' => 'client',
            ],
        ]);
    }
}