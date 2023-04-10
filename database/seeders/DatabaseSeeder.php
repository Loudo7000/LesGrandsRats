<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use DB;


class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call(CampagnesTableSeeder::class);
        $this->call(UsersTableSeeder::class);
        $this->call(ProduitsTableSeeder::class);
        $this->call(CouleursTableSeeder::class);
        $this->call(ItemsCommandesTableSeeder::class);
        $this->call(CommandesTableSeeder::class);
        $this->call(CampagnesProduitsTableSeeder::class);
    }
}
