<?php

namespace Database\Seeders;

use Database\Seeders\TrainingFixtures\BookingRoomsRecordSeeder;
use Database\Seeders\TrainingFixtures\BookingsRecordSeeder;
use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            BookingRoomsRecordSeeder::class,
            BookingsRecordSeeder::class,
        ]);
    }
}
