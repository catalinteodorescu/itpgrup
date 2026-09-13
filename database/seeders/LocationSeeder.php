<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $locations = [
            [
                'name' => 'ITPgrup Băneasa',
                'slug' => 'baneasa',
                'phone' => '021 123 4567',
                'address' => 'Șos. București-Ploiești, sector 1, București',
                'latitude' => 44.5015130,
                'longitude' => 26.0736050,
                'working_hours' => ['mon_fri' => '08:00–20:00', 'sat' => '09:00–14:00', 'sun' => 'Închis'],
                'color' => '#0F6B54',
                'appointments_per_hour' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'ITPgrup Chitila-DNCB',
                'slug' => 'chitila',
                'phone' => '021 765 4321',
                'address' => 'Str. Industriilor, Chitila, Ilfov',
                'latitude' => 44.5350000,
                'longitude' => 25.9820000,
                'working_hours' => ['mon_fri' => '08:00–19:00', 'sat' => '09:00–13:00', 'sun' => 'Închis'],
                'color' => '#0F6B54',
                'appointments_per_hour' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'ITPgrup INMA',
                'slug' => 'inma',
                'phone' => '021 111 2233',
                'address' => 'Bd. Ion Ionescu de la Brad 6 (incinta INMA), sector 1, București',
                'latitude' => 44.5120000,
                'longitude' => 26.0680000,
                'working_hours' => ['mon_fri' => '08:00–18:00', 'sat' => 'Închis', 'sun' => 'Închis'],
                'color' => '#0F6B54',
                'appointments_per_hour' => 2,
                'is_active' => false, // punct de lucru temporar inactiv - exemplu pt. panoul de admin
            ],
        ];

        foreach ($locations as $location) {
            Location::updateOrCreate(['slug' => $location['slug']], $location);
        }
    }
}
