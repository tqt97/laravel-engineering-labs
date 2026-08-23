<?php

namespace Database\Seeders;

use Database\Seeders\TrainingFixtures\UserDevicesRecordSeeder;
use Database\Seeders\TrainingFixtures\UserSessionsRecordSeeder;
use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserDevicesRecordSeeder::class,
            UserSessionsRecordSeeder::class,
        ]);
    }
}
