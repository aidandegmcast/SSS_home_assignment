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
        ));
        
        
    }
}