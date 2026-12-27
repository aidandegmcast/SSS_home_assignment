<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CarsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('cars')->delete();
        
        \DB::table('cars')->insert(array (
            0 => 
            array (
                'id' => 1,
                'user_id' => 1,
                'car_model_id' => 1,
                'year' => 2019,
                'price' => 12500.0,
                'mileage' => 48000,
                'fuel_type' => 'Hybrid',
                'transmission' => 'Automatic',
                'description' => 'Well-kept Yaris Hybrid, ideal city car. Full service history, new tyres fitted last month.',
            ),
            1 => 
            array (
                'id' => 2,
                'user_id' => 1,
                'car_model_id' => 8,
                'year' => 2017,
                'price' => 18900.0,
                'mileage' => 92000,
                'fuel_type' => 'Diesel',
                'transmission' => 'Automatic',
                'description' => '320d M Sport with leather seats, sat nav and parking sensors. Very economical on long drives.',
            ),
            2 => 
            array (
                'id' => 3,
                'user_id' => 2,
                'car_model_id' => 5,
                'year' => 2020,
                'price' => 19750.0,
                'mileage' => 35500,
                'fuel_type' => 'Petrol',
                'transmission' => 'Manual',
                'description' => 'Golf 1.5 TSI Life. One owner from new, garage kept, no accidents.',
            ),
            3 => 
            array (
                'id' => 4,
                'user_id' => 2,
                'car_model_id' => 16,
                'year' => 2021,
                'price' => 9800.0,
                'mileage' => 21000,
                'fuel_type' => 'Petrol',
                'transmission' => 'Manual',
                'description' => 'Kia Picanto in excellent condition. Cheap to insure and run, perfect first car.',
            ),
            4 => 
            array (
                'id' => 5,
                'user_id' => 3,
                'car_model_id' => 12,
                'year' => 2018,
                'price' => 16400.0,
                'mileage' => 76000,
                'fuel_type' => 'Diesel',
                'transmission' => 'Manual',
                'description' => 'Ford Kuga Titanium, spacious family SUV with panoramic roof and tow bar.',
            ),
            5 => 
            array (
                'id' => 6,
                'user_id' => 3,
                'car_model_id' => 18,
                'year' => 2023,
                'price' => 42000.0,
                'mileage' => 12000,
                'fuel_type' => 'Electric',
                'transmission' => 'Automatic',
                'description' => 'Kia EV6 GT-Line, around 500 km range. Remaining manufacturer warranty included.',
            ),
            6 => 
            array (
                'id' => 7,
                'user_id' => 4,
                'car_model_id' => 14,
                'year' => 2016,
                'price' => 11200.0,
                'mileage' => 104000,
                'fuel_type' => 'Petrol',
                'transmission' => 'Manual',
                'description' => 'Honda Civic, reliable and sporty. Timing belt recently replaced.',
            ),
            7 => 
            array (
                'id' => 8,
                'user_id' => 4,
                'car_model_id' => 3,
                'year' => 2022,
                'price' => 34500.0,
                'mileage' => 28000,
                'fuel_type' => 'Hybrid',
                'transmission' => 'Automatic',
                'description' => 'Toyota RAV4 Hybrid AWD. Adaptive cruise control, lane assist and reversing camera.',
            ),
            8 => 
            array (
                'id' => 9,
                'user_id' => 5,
                'car_model_id' => 10,
                'year' => 2015,
                'price' => 6900.0,
                'mileage' => 118000,
                'fuel_type' => 'Petrol',
                'transmission' => 'Manual',
                'description' => 'Ford Fiesta Zetec, good runner. Minor scratches on rear bumper, priced to sell.',
            ),
            9 => 
            array (
                'id' => 10,
                'user_id' => 5,
                'car_model_id' => 9,
                'year' => 2019,
                'price' => 31800.0,
                'mileage' => 64000,
                'fuel_type' => 'Diesel',
                'transmission' => 'Automatic',
                'description' => 'BMW X3 xDrive20d. Heated seats, power tailgate, full BMW service history.',
            ),
            10 => 
            array (
                'id' => 11,
                'user_id' => 1,
                'car_model_id' => 4,
                'year' => 2018,
                'price' => 10500.0,
                'mileage' => 57000,
                'fuel_type' => 'Petrol',
                'transmission' => 'Manual',
                'description' => 'VW Polo 1.0 SE. Apple CarPlay, air conditioning, two keys.',
            ),
            11 => 
            array (
                'id' => 12,
                'user_id' => 3,
                'car_model_id' => 15,
                'year' => 2020,
                'price' => 27900.0,
                'mileage' => 41000,
                'fuel_type' => 'Hybrid',
                'transmission' => 'Automatic',
                'description' => 'Honda CR-V e:HEV, very quiet and smooth. Recently serviced at main dealer.',
            ),
            12 => 
            array (
                'id' => 13,
                'user_id' => 2,
                'car_model_id' => 2,
                'year' => 2021,
                'price' => 23400.0,
                'mileage' => 30500,
                'fuel_type' => 'Hybrid',
                'transmission' => 'Automatic',
                'description' => 'Corolla Touring Sports Hybrid estate. Huge boot, very low running costs.',
            ),
            13 => 
            array (
                'id' => 14,
                'user_id' => 4,
                'car_model_id' => 17,
                'year' => 2022,
                'price' => 29500.0,
                'mileage' => 19000,
                'fuel_type' => 'Petrol',
                'transmission' => 'Automatic',
                'description' => 'Kia Sportage GT-Line, nearly new. Digital cockpit and 360 camera.',
            ),
            14 => 
            array (
                'id' => 17,
                'user_id' => 1,
                'car_model_id' => 8,
                'year' => 1997,
                'price' => 3000.0,
                'mileage' => 389456,
                'fuel_type' => 'Petrol',
                'transmission' => 'Automatic',
                'description' => 'iafjhbdmnpvhgfdhsghsgts',
            ),
        ));
        
        
    }
}