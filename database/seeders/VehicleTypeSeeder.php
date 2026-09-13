<?php

namespace Database\Seeders;

use App\Models\Location;
use App\Models\VehicleCategory;
use App\Models\VehicleType;
use Illuminate\Database\Seeder;

class VehicleTypeSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Autoturisme' => [
                ['name' => 'Autoturisme benzină / motorină / GPL / GNC', 'price' => 190],
                ['name' => 'Autoturisme 4x4', 'price' => 190],
                ['name' => 'Autoturisme hibride / electrice', 'price' => 160],
                ['name' => 'Autovehicule cu capacitate ≥ 2500 cm³', 'price' => 210],
                ['name' => 'Taxi / transport persoane regim alternativ', 'price' => 160],
                ['name' => 'Autovehicule școală de șoferi', 'price' => 160],
            ],
            'Motociclete și ATV-uri' => [
                ['name' => 'Motociclete cu 2 roți', 'price' => 90],
                ['name' => 'Moto tricicluri și cvadricicluri (ATV)', 'price' => 90],
            ],
            'Utilitare și speciale' => [
                ['name' => 'Autoutilitare, mixte, speciale, microbuze', 'price' => 260],
            ],
        ];

        $locations = Location::all();

        foreach ($categories as $categoryName => $types) {
            $category = VehicleCategory::updateOrCreate(['name' => $categoryName]);

            foreach ($types as $type) {
                $vehicleType = VehicleType::updateOrCreate(
                    ['vehicle_category_id' => $category->id, 'name' => $type['name']],
                    ['is_active' => true]
                );

                foreach ($locations as $location) {
                    $vehicleType->locationPrices()->updateOrCreate(
                        ['location_id' => $location->id],
                        ['price' => $type['price']]
                    );
                }
            }
        }
    }
}
