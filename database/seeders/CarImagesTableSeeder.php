<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CarImagesTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('car_images')->delete();
        
        \DB::table('car_images')->insert(array (
            0 => 
            array (
                'id' => 1,
                'car_id' => 1,
                'path' => 'car_images/car1_front.jpg',
            ),
            1 => 
            array (
                'id' => 2,
                'car_id' => 1,
                'path' => 'car_images/car1_interior.jpg',
            ),
            2 => 
            array (
                'id' => 3,
                'car_id' => 2,
                'path' => 'car_images/car2_front.jpg',
            ),
            3 => 
            array (
                'id' => 4,
                'car_id' => 2,
                'path' => 'car_images/car2_side.jpg',
            ),
            4 => 
            array (
                'id' => 5,
                'car_id' => 2,
                'path' => 'car_images/car2_interior.jpg',
            ),
            5 => 
            array (
                'id' => 6,
                'car_id' => 3,
                'path' => 'car_images/car3_front.jpg',
            ),
            6 => 
            array (
                'id' => 7,
                'car_id' => 4,
                'path' => 'car_images/car4_front.jpg',
            ),
            7 => 
            array (
                'id' => 8,
                'car_id' => 4,
                'path' => 'car_images/car4_rear.jpg',
            ),
            8 => 
            array (
                'id' => 9,
                'car_id' => 5,
                'path' => 'car_images/car5_front.jpg',
            ),
            9 => 
            array (
                'id' => 10,
                'car_id' => 5,
                'path' => 'car_images/car5_boot.jpg',
            ),
            10 => 
            array (
                'id' => 11,
                'car_id' => 6,
                'path' => 'car_images/car6_front.jpg',
            ),
            11 => 
            array (
                'id' => 12,
                'car_id' => 6,
                'path' => 'car_images/car6_interior.jpg',
            ),
            12 => 
            array (
                'id' => 13,
                'car_id' => 6,
                'path' => 'car_images/car6_charging.jpg',
            ),
            13 => 
            array (
                'id' => 14,
                'car_id' => 7,
                'path' => 'car_images/car7_front.jpg',
            ),
            14 => 
            array (
                'id' => 15,
                'car_id' => 8,
                'path' => 'car_images/car8_front.jpg',
            ),
            15 => 
            array (
                'id' => 16,
                'car_id' => 8,
                'path' => 'car_images/car8_side.jpg',
            ),
            16 => 
            array (
                'id' => 17,
                'car_id' => 9,
                'path' => 'car_images/car9_front.jpg',
            ),
            17 => 
            array (
                'id' => 18,
                'car_id' => 10,
                'path' => 'car_images/car10_front.jpg',
            ),
            18 => 
            array (
                'id' => 19,
                'car_id' => 10,
                'path' => 'car_images/car10_interior.jpg',
            ),
            19 => 
            array (
                'id' => 20,
                'car_id' => 11,
                'path' => 'car_images/car11_front.jpg',
            ),
            20 => 
            array (
                'id' => 21,
                'car_id' => 12,
                'path' => 'car_images/car12_front.jpg',
            ),
            21 => 
            array (
                'id' => 22,
                'car_id' => 12,
                'path' => 'car_images/car12_rear.jpg',
            ),
            22 => 
            array (
                'id' => 23,
                'car_id' => 13,
                'path' => 'car_images/car13_front.jpg',
            ),
            23 => 
            array (
                'id' => 24,
                'car_id' => 14,
                'path' => 'car_images/car14_front.jpg',
            ),
            24 => 
            array (
                'id' => 25,
                'car_id' => 14,
                'path' => 'car_images/car14_interior.jpg',
            ),
            25 => 
            array (
                'id' => 29,
                'car_id' => 17,
                'path' => 'car_images/lWi2sIVIiQmMdB3b1tzr71hb529yq7xjlKOJhtUx.jpg',
            ),
            26 => 
            array (
                'id' => 30,
                'car_id' => 17,
                'path' => 'car_images/3IPNvQZJBPXghg1yvbXw6P0kYQWnJ0bvGwwimxUw.jpg',
            ),
            27 => 
            array (
                'id' => 31,
                'car_id' => 18,
                'path' => 'car_images/car18_front.jpg',
            ),
            28 => 
            array (
                'id' => 32,
                'car_id' => 18,
                'path' => 'car_images/car18_rear.jpg',
            ),
            29 => 
            array (
                'id' => 33,
                'car_id' => 18,
                'path' => 'car_images/car18_interior.jpg',
            ),
            30 => 
            array (
                'id' => 34,
                'car_id' => 19,
                'path' => 'car_images/car19_front.jpg',
            ),
            31 => 
            array (
                'id' => 35,
                'car_id' => 19,
                'path' => 'car_images/car19_rear.jpg',
            ),
            32 => 
            array (
                'id' => 36,
                'car_id' => 20,
                'path' => 'car_images/car20_front.jpg',
            ),
            33 => 
            array (
                'id' => 37,
                'car_id' => 20,
                'path' => 'car_images/car20_rear.jpg',
            ),
            34 => 
            array (
                'id' => 38,
                'car_id' => 21,
                'path' => 'car_images/car21_front.jpg',
            ),
            35 => 
            array (
                'id' => 39,
                'car_id' => 21,
                'path' => 'car_images/car21_rear.jpg',
            ),
            36 => 
            array (
                'id' => 40,
                'car_id' => 22,
                'path' => 'car_images/car22_front.jpg',
            ),
            37 => 
            array (
                'id' => 41,
                'car_id' => 22,
                'path' => 'car_images/car22_rear.jpg',
            ),
            38 => 
            array (
                'id' => 42,
                'car_id' => 23,
                'path' => 'car_images/car23_front.jpg',
            ),
            39 => 
            array (
                'id' => 43,
                'car_id' => 23,
                'path' => 'car_images/car23_rear.jpg',
            ),
            40 => 
            array (
                'id' => 44,
                'car_id' => 24,
                'path' => 'car_images/car24_front.jpg',
            ),
            41 => 
            array (
                'id' => 45,
                'car_id' => 24,
                'path' => 'car_images/car24_rear.jpg',
            ),
            42 => 
            array (
                'id' => 46,
                'car_id' => 25,
                'path' => 'car_images/car25_front.jpg',
            ),
            43 => 
            array (
                'id' => 47,
                'car_id' => 25,
                'path' => 'car_images/car25_rear.jpg',
            ),
            44 => 
            array (
                'id' => 48,
                'car_id' => 26,
                'path' => 'car_images/car26_front.jpg',
            ),
            45 => 
            array (
                'id' => 49,
                'car_id' => 26,
                'path' => 'car_images/car26_rear.jpg',
            ),
            46 => 
            array (
                'id' => 50,
                'car_id' => 27,
                'path' => 'car_images/car27_front.jpg',
            ),
            47 => 
            array (
                'id' => 51,
                'car_id' => 27,
                'path' => 'car_images/car27_rear.jpg',
            ),
            48 => 
            array (
                'id' => 52,
                'car_id' => 28,
                'path' => 'car_images/car28_front.jpg',
            ),
            49 => 
            array (
                'id' => 53,
                'car_id' => 28,
                'path' => 'car_images/car28_rear.jpg',
            ),
            50 => 
            array (
                'id' => 54,
                'car_id' => 29,
                'path' => 'car_images/car29_front.jpg',
            ),
            51 => 
            array (
                'id' => 55,
                'car_id' => 29,
                'path' => 'car_images/car29_rear.jpg',
            ),
            52 => 
            array (
                'id' => 56,
                'car_id' => 30,
                'path' => 'car_images/car30_front.jpg',
            ),
            53 => 
            array (
                'id' => 57,
                'car_id' => 30,
                'path' => 'car_images/car30_rear.jpg',
            ),
            54 => 
            array (
                'id' => 58,
                'car_id' => 31,
                'path' => 'car_images/car31_front.jpg',
            ),
            55 => 
            array (
                'id' => 59,
                'car_id' => 31,
                'path' => 'car_images/car31_rear.jpg',
            ),
            56 => 
            array (
                'id' => 60,
                'car_id' => 32,
                'path' => 'car_images/car32_front.jpg',
            ),
            57 => 
            array (
                'id' => 61,
                'car_id' => 32,
                'path' => 'car_images/car32_rear.jpg',
            ),
            58 => 
            array (
                'id' => 62,
                'car_id' => 33,
                'path' => 'car_images/car33_front.jpg',
            ),
            59 => 
            array (
                'id' => 63,
                'car_id' => 33,
                'path' => 'car_images/car33_rear.jpg',
            ),
            60 => 
            array (
                'id' => 64,
                'car_id' => 34,
                'path' => 'car_images/car34_front.jpg',
            ),
            61 => 
            array (
                'id' => 65,
                'car_id' => 34,
                'path' => 'car_images/car34_rear.jpg',
            ),
            62 => 
            array (
                'id' => 66,
                'car_id' => 35,
                'path' => 'car_images/car35_front.jpg',
            ),
            63 => 
            array (
                'id' => 67,
                'car_id' => 35,
                'path' => 'car_images/car35_rear.jpg',
            ),
            64 => 
            array (
                'id' => 68,
                'car_id' => 36,
                'path' => 'car_images/car36_front.jpg',
            ),
            65 => 
            array (
                'id' => 69,
                'car_id' => 36,
                'path' => 'car_images/car36_rear.jpg',
            ),
            66 => 
            array (
                'id' => 70,
                'car_id' => 37,
                'path' => 'car_images/car37_front.jpg',
            ),
            67 => 
            array (
                'id' => 71,
                'car_id' => 37,
                'path' => 'car_images/car37_rear.jpg',
            ),
            68 => 
            array (
                'id' => 72,
                'car_id' => 38,
                'path' => 'car_images/car38_front.jpg',
            ),
            69 => 
            array (
                'id' => 73,
                'car_id' => 38,
                'path' => 'car_images/car38_rear.jpg',
            ),
            70 => 
            array (
                'id' => 74,
                'car_id' => 39,
                'path' => 'car_images/car39_front.jpg',
            ),
            71 => 
            array (
                'id' => 75,
                'car_id' => 39,
                'path' => 'car_images/car39_rear.jpg',
            ),
        ));
        
        
    }
}