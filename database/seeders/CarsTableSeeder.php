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
            15 => 
            array (
                'id' => 18,
                'user_id' => 2,
                'car_model_id' => 11,
                'year' => 2019,
                'price' => 15900.0,
                'mileage' => 52000,
                'fuel_type' => 'Petrol',
                'transmission' => 'Manual',
                'description' => 'Ford Focus Active 1.0 EcoBoost. Raised ride height, SYNC 3 with sat nav and rear parking sensors.',
            ),
            16 => 
            array (
                'id' => 19,
                'user_id' => 3,
                'car_model_id' => 87,
                'year' => 2017,
                'price' => 13200.0,
                'mileage' => 81000,
                'fuel_type' => 'Petrol',
                'transmission' => 'Manual',
                'description' => 'Seat Leon FR 1.4 TSI. Full LED headlights, sport seats and a fresh service last month.',
            ),
            17 => 
            array (
                'id' => 20,
                'user_id' => 4,
                'car_model_id' => 47,
                'year' => 2019,
                'price' => 18400.0,
                'mileage' => 39000,
                'fuel_type' => 'Petrol',
                'transmission' => 'Manual',
                'description' => 'Mazda 3 SE-L 2.0. Head-up display, radar cruise control and a very well finished cabin.',
            ),
            18 => 
            array (
                'id' => 21,
                'user_id' => 5,
                'car_model_id' => 78,
                'year' => 2018,
                'price' => 9700.0,
                'mileage' => 63000,
                'fuel_type' => 'Petrol',
                'transmission' => 'Manual',
                'description' => 'Renault Clio 0.9 TCe Dynamique S Nav. Keyless entry, touchscreen sat nav, cheap to run.',
            ),
            19 => 
            array (
                'id' => 22,
                'user_id' => 2,
                'car_model_id' => 42,
                'year' => 2017,
                'price' => 8200.0,
                'mileage' => 46000,
                'fuel_type' => 'Petrol',
                'transmission' => 'Automatic',
                'description' => 'Hyundai i10 1.2 automatic. Heated seats and steering wheel, very easy to park.',
            ),
            20 => 
            array (
                'id' => 23,
                'user_id' => 3,
                'car_model_id' => 90,
                'year' => 2018,
                'price' => 9300.0,
                'mileage' => 58000,
                'fuel_type' => 'Petrol',
                'transmission' => 'Manual',
                'description' => 'Skoda Fabia 1.0 MPI SE. Practical and roomy for its size, road licence paid for the year.',
            ),
            21 => 
            array (
                'id' => 24,
                'user_id' => 4,
                'car_model_id' => 35,
                'year' => 2017,
                'price' => 10400.0,
                'mileage' => 49000,
                'fuel_type' => 'Petrol',
                'transmission' => 'Manual',
                'description' => 'Nissan Micra 0.9 IG-T N-Connecta. Reversing camera, Apple CarPlay and alloy wheels.',
            ),
            22 => 
            array (
                'id' => 25,
                'user_id' => 5,
                'car_model_id' => 36,
                'year' => 2018,
                'price' => 17200.0,
                'mileage' => 72000,
                'fuel_type' => 'Diesel',
                'transmission' => 'Manual',
                'description' => 'Nissan Qashqai 1.5 dCi N-Connecta. Panoramic roof, 360 camera, ideal family car.',
            ),
            23 => 
            array (
                'id' => 26,
                'user_id' => 2,
                'car_model_id' => 44,
                'year' => 2018,
                'price' => 18600.0,
                'mileage' => 66000,
                'fuel_type' => 'Petrol',
                'transmission' => 'Manual',
                'description' => 'Hyundai Tucson 1.6 T-GDi Go! SE. Spacious boot, heated front seats, two keys.',
            ),
            24 => 
            array (
                'id' => 27,
                'user_id' => 3,
                'car_model_id' => 40,
                'year' => 2016,
                'price' => 19800.0,
                'mileage' => 98000,
                'fuel_type' => 'Diesel',
                'transmission' => 'Automatic',
                'description' => 'Mercedes C220d Sport Premium. Leather interior, LED headlights, full service history.',
            ),
            25 => 
            array (
                'id' => 28,
                'user_id' => 4,
                'car_model_id' => 28,
                'year' => 2018,
                'price' => 31500.0,
                'mileage' => 79000,
                'fuel_type' => 'Diesel',
                'transmission' => 'Automatic',
                'description' => 'BMW 520d xDrive M Sport. Digital dash, heated leather seats, superb motorway car.',
            ),
            26 => 
            array (
                'id' => 29,
                'user_id' => 5,
                'car_model_id' => 8,
                'year' => 2019,
                'price' => 29900.0,
                'mileage' => 61000,
                'fuel_type' => 'Diesel',
                'transmission' => 'Automatic',
                'description' => 'BMW 320d xDrive M Sport, latest G20 shape. Live Cockpit and wireless charging.',
            ),
            27 => 
            array (
                'id' => 30,
                'user_id' => 2,
                'car_model_id' => 94,
                'year' => 2018,
                'price' => 27500.0,
                'mileage' => 68000,
                'fuel_type' => 'Diesel',
                'transmission' => 'Automatic',
                'description' => 'Volvo XC40 D3 AWD Momentum Pro. Pilot Assist, power tailgate and excellent safety rating.',
            ),
            28 => 
            array (
                'id' => 31,
                'user_id' => 3,
                'car_model_id' => 41,
                'year' => 2017,
                'price' => 22900.0,
                'mileage' => 84000,
                'fuel_type' => 'Diesel',
                'transmission' => 'Automatic',
                'description' => 'Mercedes GLA 220d AMG Line. Half leather sport seats, reversing camera, one previous owner.',
            ),
            29 => 
            array (
                'id' => 32,
                'user_id' => 4,
                'car_model_id' => 30,
                'year' => 2018,
                'price' => 23800.0,
                'mileage' => 57000,
                'fuel_type' => 'Petrol',
                'transmission' => 'Automatic',
                'description' => 'BMW X1 sDrive18i xLine. Folding rear seats, sat nav and dual zone climate control.',
            ),
            30 => 
            array (
                'id' => 33,
                'user_id' => 5,
                'car_model_id' => 101,
                'year' => 2018,
                'price' => 46500.0,
                'mileage' => 54000,
                'fuel_type' => 'Petrol',
                'transmission' => 'Automatic',
                'description' => 'Porsche Macan 2.0 PDK. Full Porsche service history, heated seats, never tracked.',
            ),
            31 => 
            array (
                'id' => 34,
                'user_id' => 2,
                'car_model_id' => 49,
                'year' => 2016,
                'price' => 17900.0,
                'mileage' => 42000,
                'fuel_type' => 'Petrol',
                'transmission' => 'Manual',
                'description' => 'Mazda MX-5 1.5 Sport Nav soft top. Perfect summer car, always kept in a garage.',
            ),
            32 => 
            array (
                'id' => 35,
                'user_id' => 3,
                'car_model_id' => 53,
                'year' => 1990,
                'price' => 5800.0,
                'mileage' => 142000,
                'fuel_type' => 'Petrol',
                'transmission' => 'Manual',
                'description' => 'Classic Peugeot 205 GR 1.4. Original condition, lots of paperwork, starts first time.',
            ),
            33 => 
            array (
                'id' => 36,
                'user_id' => 4,
                'car_model_id' => 21,
                'year' => 2018,
                'price' => 28900.0,
                'mileage' => 95000,
                'fuel_type' => 'Diesel',
                'transmission' => 'Manual',
                'description' => 'Toyota Hilux 2.4 D-4D Invincible X 4WD. Hardtop canopy, tow bar, strong workhorse.',
            ),
            34 => 
            array (
                'id' => 37,
                'user_id' => 5,
                'car_model_id' => 100,
                'year' => 2020,
                'price' => 82000.0,
                'mileage' => 31000,
                'fuel_type' => 'Electric',
                'transmission' => 'Automatic',
                'description' => 'Porsche Taycan 4S. 79 kWh battery, air suspension, home charger included in the sale.',
            ),
            35 => 
            array (
                'id' => 38,
                'user_id' => 1,
                'car_model_id' => 38,
                'year' => 2018,
                'price' => 14900.0,
                'mileage' => 47000,
                'fuel_type' => 'Electric',
                'transmission' => 'Automatic',
                'description' => 'Nissan Leaf 40 kWh Tekna. ProPilot, Bose sound system and healthy battery.',
            ),
            36 => 
            array (
                'id' => 39,
                'user_id' => 3,
                'car_model_id' => 7,
                'year' => 2019,
                'price' => 24700.0,
                'mileage' => 44000,
                'fuel_type' => 'Petrol',
                'transmission' => 'Manual',
                'description' => 'BMW 118i M Sport, new shape. Sport seats, ambient lighting, serviced on time.',
            ),
        ));
        
        
    }
}