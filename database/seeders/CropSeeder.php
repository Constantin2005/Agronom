<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Crop;
class CropSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $crops = [
            [
                'name' => 'Огурец', 
                'kc_coefficient' => 1.0, 
                'frost_resistance' => 0, 
                'heat_resistance' => 30, 
                'temperature_for_covering' => 10
            ],
            [
                'name' => 'Томат', 
                'kc_coefficient' => 0.8, 
                'frost_resistance' => 0, 
                'heat_resistance' => 35, 
                'temperature_for_covering' => 12
            ],
            [
                'name' => 'Картофель', 
                'kc_coefficient' => 0.9, 
                'frost_resistance' => -2, 
                'heat_resistance' => 25, 
                'temperature_for_covering' => 5
            ],
            [
                'name' => 'Перец', 
                'kc_coefficient' => 0.9, 
                'frost_resistance' => 5, 
                'heat_resistance' => 30, 
                'temperature_for_covering' => 15
            ]
        ];

        foreach ($crops as $crop) {
            Crop::updateOrCreate(['name' => $crop['name']], $crop);
        }
    }
}