<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\FeatureFlagsRecord;
use Illuminate\Database\Seeder;

final class FeatureFlagsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (FeatureFlagsRecord::query()->exists()) {
            return;
        }

        FeatureFlagsRecord::factory()->count(2)->create();
    }
}
