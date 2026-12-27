<?php

namespace Database\Seeders;

use App\Models\Make;
use Illuminate\Database\Seeder;

class MakeSeeder extends Seeder
{
    public function run(): void
    {
        $makes = [
            'Toyota'        => ['Corolla', 'Yaris / Vitz', 'RAV4', 'C-HR', 'Tercel / Corsa', 'Hilux', 'Prius', 'Passo'],
            'Volkswagen'    => ['Golf', 'Polo', 'Tiguan', 'Passat', 'Bora'],
            'BMW'           => ['1 Series', '2 Series', '3 Series', '4 Series', '5 Series', '6 - 8 Series', 'X1', 'X5'],
            'Ford'          => ['Fiesta', 'Focus', 'Kuga', 'Puma'],
            'Kia'           => ['Picanto', 'Sportage', 'Ceed', 'Niro'],
            'Nissan'        => ['Micra', 'Qashqai', 'Juke', 'Leaf'],
            'Honda'         => ['Civic', 'Jazz', 'CR-V'],
            'Mercedes-Benz' => ['A-Class', 'C-Class', 'GLA'],
            'Hyundai'       => ['i10', 'i20', 'Tucson', 'Kona'],
            'Mazda'         => ['2 / Demio', '3', 'CX-30', 'MX-5'],
            'Peugeot'       => ['106', '107', '108', '205', '206', '207', '208', '306', '307', '308', '309', '405', '406', '407', '408', '1007', '2008', '3008', '4007', '4008', '5008', 'RCZ', 'Bipper', 'Rifter', 'Expert', 'Boxer', 'Partner', 'Landtrek'],
            'Renault'       => ['Clio', 'Captur', 'Megane', 'Kadjar'],
            'Audi'          => ['A1', 'A3', 'Q2', 'Q5'],
            'Seat'          => ['Ibiza', 'Leon', 'Arona', 'Cordoba'],
            'Skoda'         => ['Fabia', 'Octavia', 'Favorit'],
            'Volvo'         => ['V40', 'XC40', 'XC60', 'XC90'],
            'Porsche'       => ['Panamera', 'GT*', 'Cayenne', 'Taycan', 'Macan', 'Boxster'],
        ];

        foreach ($makes as $makeName => $models) {
            $make = Make::create(['name' => $makeName]);

            foreach ($models as $modelName) {
                $make->carModels()->create(['name' => $modelName]);
            }
        }
    }
}