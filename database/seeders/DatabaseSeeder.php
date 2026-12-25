<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

// Dikerjakan oleh Muhammad Ghazy (134)
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            BookingDemoSeeder::class,
            RescheduleDemoSeeder::class,
            TrackingDemoSeeder::class,
            PusatBantuanSeeder::class,
        ]);
    }
}
