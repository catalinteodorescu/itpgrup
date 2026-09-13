<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            LocationSeeder::class,
            VehicleTypeSeeder::class,
            AnnouncementSeeder::class,
            DemoDataSeeder::class,
        ]);
    }
}
