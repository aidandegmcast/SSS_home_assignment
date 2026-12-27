<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CarModelsTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('car_models')->delete();

        DB::table('car_models')->insert([
            // Toyota
            ['id' =>   1, 'name' => 'Yaris / Vitz', 'make_id' =>  1],
            ['id' =>   2, 'name' => 'Corolla', 'make_id' =>  1],
            ['id' =>   3, 'name' => 'RAV4', 'make_id' =>  1],
            ['id' =>  19, 'name' => 'C-HR', 'make_id' =>  1],
            ['id' =>  20, 'name' => 'Tercel / Corsa', 'make_id' =>  1],
            ['id' =>  21, 'name' => 'Hilux', 'make_id' =>  1],
            ['id' =>  22, 'name' => 'Prius', 'make_id' =>  1],
            ['id' =>  23, 'name' => 'Passo', 'make_id' =>  1],

            // Volkswagen
            ['id' =>   4, 'name' => 'Polo', 'make_id' =>  2],
            ['id' =>   5, 'name' => 'Golf', 'make_id' =>  2],
            ['id' =>   6, 'name' => 'Tiguan', 'make_id' =>  2],
            ['id' =>  24, 'name' => 'Passat', 'make_id' =>  2],
            ['id' =>  25, 'name' => 'Bora', 'make_id' =>  2],

            // BMW
            ['id' =>   7, 'name' => '1 Series', 'make_id' =>  3],
            ['id' =>   8, 'name' => '3 Series', 'make_id' =>  3],
            ['id' =>   9, 'name' => 'X3', 'make_id' =>  3],
            ['id' =>  26, 'name' => '2 Series', 'make_id' =>  3],
            ['id' =>  27, 'name' => '4 Series', 'make_id' =>  3],
            ['id' =>  28, 'name' => '5 Series', 'make_id' =>  3],
            ['id' =>  29, 'name' => '6 - 8 Series', 'make_id' =>  3],
            ['id' =>  30, 'name' => 'X1', 'make_id' =>  3],
            ['id' =>  31, 'name' => 'X5', 'make_id' =>  3],

            // Ford
            ['id' =>  10, 'name' => 'Fiesta', 'make_id' =>  4],
            ['id' =>  11, 'name' => 'Focus', 'make_id' =>  4],
            ['id' =>  12, 'name' => 'Kuga', 'make_id' =>  4],
            ['id' =>  32, 'name' => 'Puma', 'make_id' =>  4],

            // Honda
            ['id' =>  13, 'name' => 'Jazz', 'make_id' =>  5],
            ['id' =>  14, 'name' => 'Civic', 'make_id' =>  5],
            ['id' =>  15, 'name' => 'CR-V', 'make_id' =>  5],

            // Kia
            ['id' =>  16, 'name' => 'Picanto', 'make_id' =>  6],
            ['id' =>  17, 'name' => 'Sportage', 'make_id' =>  6],
            ['id' =>  18, 'name' => 'EV6', 'make_id' =>  6],
            ['id' =>  33, 'name' => 'Ceed', 'make_id' =>  6],
            ['id' =>  34, 'name' => 'Niro', 'make_id' =>  6],

            // Nissan
            ['id' =>  35, 'name' => 'Micra', 'make_id' =>  7],
            ['id' =>  36, 'name' => 'Qashqai', 'make_id' =>  7],
            ['id' =>  37, 'name' => 'Juke', 'make_id' =>  7],
            ['id' =>  38, 'name' => 'Leaf', 'make_id' =>  7],

            // Mercedes-Benz
            ['id' =>  39, 'name' => 'A-Class', 'make_id' =>  8],
            ['id' =>  40, 'name' => 'C-Class', 'make_id' =>  8],
            ['id' =>  41, 'name' => 'GLA', 'make_id' =>  8],

            // Hyundai
            ['id' =>  42, 'name' => 'i10', 'make_id' =>  9],
            ['id' =>  43, 'name' => 'i20', 'make_id' =>  9],
            ['id' =>  44, 'name' => 'Tucson', 'make_id' =>  9],
            ['id' =>  45, 'name' => 'Kona', 'make_id' =>  9],

            // Mazda
            ['id' =>  46, 'name' => '2 / Demio', 'make_id' => 10],
            ['id' =>  47, 'name' => '3', 'make_id' => 10],
            ['id' =>  48, 'name' => 'CX-30', 'make_id' => 10],
            ['id' =>  49, 'name' => 'MX-5', 'make_id' => 10],

            // Peugeot
            ['id' =>  50, 'name' => '106', 'make_id' => 11],
            ['id' =>  51, 'name' => '107', 'make_id' => 11],
            ['id' =>  52, 'name' => '108', 'make_id' => 11],
            ['id' =>  53, 'name' => '205', 'make_id' => 11],
            ['id' =>  54, 'name' => '206', 'make_id' => 11],
            ['id' =>  55, 'name' => '207', 'make_id' => 11],
            ['id' =>  56, 'name' => '208', 'make_id' => 11],
            ['id' =>  57, 'name' => '306', 'make_id' => 11],
            ['id' =>  58, 'name' => '307', 'make_id' => 11],
            ['id' =>  59, 'name' => '308', 'make_id' => 11],
            ['id' =>  60, 'name' => '309', 'make_id' => 11],
            ['id' =>  61, 'name' => '405', 'make_id' => 11],
            ['id' =>  62, 'name' => '406', 'make_id' => 11],
            ['id' =>  63, 'name' => '407', 'make_id' => 11],
            ['id' =>  64, 'name' => '408', 'make_id' => 11],
            ['id' =>  65, 'name' => '1007', 'make_id' => 11],
            ['id' =>  66, 'name' => '2008', 'make_id' => 11],
            ['id' =>  67, 'name' => '3008', 'make_id' => 11],
            ['id' =>  68, 'name' => '4007', 'make_id' => 11],
            ['id' =>  69, 'name' => '4008', 'make_id' => 11],
            ['id' =>  70, 'name' => '5008', 'make_id' => 11],
            ['id' =>  71, 'name' => 'RCZ', 'make_id' => 11],
            ['id' =>  72, 'name' => 'Bipper', 'make_id' => 11],
            ['id' =>  73, 'name' => 'Rifter', 'make_id' => 11],
            ['id' =>  74, 'name' => 'Expert', 'make_id' => 11],
            ['id' =>  75, 'name' => 'Boxer', 'make_id' => 11],
            ['id' =>  76, 'name' => 'Partner', 'make_id' => 11],
            ['id' =>  77, 'name' => 'Landtrek', 'make_id' => 11],

            // Renault
            ['id' =>  78, 'name' => 'Clio', 'make_id' => 12],
            ['id' =>  79, 'name' => 'Captur', 'make_id' => 12],
            ['id' =>  80, 'name' => 'Megane', 'make_id' => 12],
            ['id' =>  81, 'name' => 'Kadjar', 'make_id' => 12],

            // Audi
            ['id' =>  82, 'name' => 'A1', 'make_id' => 13],
            ['id' =>  83, 'name' => 'A3', 'make_id' => 13],
            ['id' =>  84, 'name' => 'Q2', 'make_id' => 13],
            ['id' =>  85, 'name' => 'Q5', 'make_id' => 13],

            // Seat
            ['id' =>  86, 'name' => 'Ibiza', 'make_id' => 14],
            ['id' =>  87, 'name' => 'Leon', 'make_id' => 14],
            ['id' =>  88, 'name' => 'Arona', 'make_id' => 14],
            ['id' =>  89, 'name' => 'Cordoba', 'make_id' => 14],

            // Skoda
            ['id' =>  90, 'name' => 'Fabia', 'make_id' => 15],
            ['id' =>  91, 'name' => 'Octavia', 'make_id' => 15],
            ['id' =>  92, 'name' => 'Favorit', 'make_id' => 15],

            // Volvo
            ['id' =>  93, 'name' => 'V40', 'make_id' => 16],
            ['id' =>  94, 'name' => 'XC40', 'make_id' => 16],
            ['id' =>  95, 'name' => 'XC60', 'make_id' => 16],
            ['id' =>  96, 'name' => 'XC90', 'make_id' => 16],

            // Porsche
            ['id' =>  97, 'name' => 'Panamera', 'make_id' => 17],
            ['id' =>  98, 'name' => 'GT*', 'make_id' => 17],
            ['id' =>  99, 'name' => 'Cayenne', 'make_id' => 17],
            ['id' => 100, 'name' => 'Taycan', 'make_id' => 17],
            ['id' => 101, 'name' => 'Macan', 'make_id' => 17],
            ['id' => 102, 'name' => 'Boxster', 'make_id' => 17],
        ]);
    }
}