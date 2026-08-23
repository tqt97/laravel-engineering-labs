<?php

namespace Database\Seeders;

use Database\Seeders\TrainingFixtures\TenantsRecordSeeder;
use Database\Seeders\TrainingFixtures\TenantProjectsRecordSeeder;
use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            TenantsRecordSeeder::class,
            TenantProjectsRecordSeeder::class,
        ]);
    }
}
