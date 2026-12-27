<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MakesTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('makes')->delete();

        DB::table('makes')->insert([
            ['id' =>  1, 'name' => 'Toyota'],
            ['id' =>  2, 'name' => 'Volkswagen'],
            ['id' =>  3, 'name' => 'BMW'],
            ['id' =>  4, 'name' => 'Ford'],
            ['id' =>  5, 'name' => 'Honda'],
            ['id' =>  6, 'name' => 'Kia'],
            ['id' =>  7, 'name' => 'Nissan'],
            ['id' =>  8, 'name' => 'Mercedes-Benz'],
            ['id' =>  9, 'name' => 'Hyundai'],
            ['id' => 10, 'name' => 'Mazda'],
            ['id' => 11, 'name' => 'Peugeot'],
            ['id' => 12, 'name' => 'Renault'],
            ['id' => 13, 'name' => 'Audi'],
            ['id' => 14, 'name' => 'Seat'],
            ['id' => 15, 'name' => 'Skoda'],
            ['id' => 16, 'name' => 'Volvo'],
            ['id' => 17, 'name' => 'Porsche'],
        ]);
    }
}