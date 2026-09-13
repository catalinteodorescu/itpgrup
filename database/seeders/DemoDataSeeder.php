<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Inspection;
use App\Models\Inspector;
use App\Models\InsurancePolicy;
use App\Models\Insurer;
use App\Models\Location;
use App\Models\Vehicle;
use App\Models\VehicleType;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $baneasa = Location::where('slug', 'baneasa')->first();
        $chitila = Location::where('slug', 'chitila')->first();

        if (! $baneasa || ! $chitila) {
            return;
        }

        $insurerAllianz = Insurer::updateOrCreate(['name' => 'Allianz-Țiriac']);
        $insurerGroupama = Insurer::updateOrCreate(['name' => 'Groupama']);
        Insurer::updateOrCreate(['name' => 'Omniasig']);
        Insurer::updateOrCreate(['name' => 'Euroins']);

        $inspectorPopescu = Inspector::updateOrCreate(
            ['location_id' => $baneasa->id, 'name' => 'Ing. Andrei Popescu'],
            ['is_active' => true]
        );
        Inspector::updateOrCreate(
            ['location_id' => $chitila->id, 'name' => 'Ing. Mihai Ionescu'],
            ['is_active' => true]
        );

        $carType = VehicleType::where('name', 'like', 'Autoturisme benzină%')->first();

        $demoCustomers = [
            ['name' => 'Radu Constantinescu', 'phone' => '0722 111 222', 'email' => 'radu.c@example.com', 'plate' => 'B123ABC', 'manufacturer' => 'Volkswagen', 'model' => 'Golf'],
            ['name' => 'Elena Marinescu', 'phone' => '0733 222 333', 'email' => 'elena.m@example.com', 'plate' => 'B45XYZ', 'manufacturer' => 'Dacia', 'model' => 'Duster'],
            ['name' => 'Cristian Dumitru', 'phone' => '0744 333 444', 'email' => null, 'plate' => 'IF07CDU', 'manufacturer' => 'Skoda', 'model' => 'Octavia'],
        ];

        foreach ($demoCustomers as $data) {
            $customer = Customer::updateOrCreate(
                ['phone' => $data['phone']],
                ['name' => $data['name'], 'email' => $data['email']]
            );

            $vehicle = Vehicle::updateOrCreate(
                ['plate_number' => $data['plate']],
                [
                    'customer_id' => $customer->id,
                    'manufacturer' => $data['manufacturer'],
                    'model' => $data['model'],
                    'vehicle_type' => 'auto',
                    'fuel_type' => 'Benzină',
                    'engine_capacity' => '1600',
                ]
            );

            Appointment::create([
                'customer_id' => $customer->id,
                'vehicle_id' => $vehicle->id,
                'location_id' => $baneasa->id,
                'vehicle_type_id' => $carType?->id,
                'scheduled_at' => now()->addDays(rand(1, 10))->setTime(rand(9, 17), [0, 30][rand(0, 1)]),
                'status' => Appointment::STATUS_CONFIRMED,
            ]);

            Inspection::create([
                'vehicle_id' => $vehicle->id,
                'customer_id' => $customer->id,
                'location_id' => $baneasa->id,
                'inspector_id' => $inspectorPopescu->id,
                'insurer_id' => $insurerAllianz->id,
                'inspected_at' => now()->subMonths(rand(1, 10)),
                'valid_until' => now()->addMonths(rand(-2, 12)),
                'odometer_km' => rand(30000, 180000),
                'cost' => 190,
                'is_paid' => true,
                'is_active' => true,
            ]);

            InsurancePolicy::create([
                'vehicle_id' => $vehicle->id,
                'customer_id' => $customer->id,
                'insurer_id' => $insurerGroupama->id,
                'location_id' => $baneasa->id,
                'starts_on' => now()->subMonths(2),
                'ends_on' => now()->addMonths(10),
                'is_active' => true,
            ]);
        }
    }
}
