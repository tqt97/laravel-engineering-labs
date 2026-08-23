<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\FeatureFlagTargetsRecord;
use Illuminate\Database\Seeder;

final class FeatureFlagTargetsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (FeatureFlagTargetsRecord::query()->exists()) {
            return;
        }

        FeatureFlagTargetsRecord::factory()->count(2)->create();
    }
}
