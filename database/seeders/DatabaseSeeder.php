<?php

namespace Database\Seeders;

use Database\Seeders\TrainingFixtures\FeatureFlagsRecordSeeder;
use Database\Seeders\TrainingFixtures\FeatureFlagTargetsRecordSeeder;
use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            FeatureFlagsRecordSeeder::class,
            FeatureFlagTargetsRecordSeeder::class,
        ]);
    }
}
