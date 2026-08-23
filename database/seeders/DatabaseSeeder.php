<?php

namespace Database\Seeders;

use Database\Seeders\TrainingFixtures\MigrationDemoCustomersRecordSeeder;
use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            MigrationDemoCustomersRecordSeeder::class,
        ]);
    }
}
