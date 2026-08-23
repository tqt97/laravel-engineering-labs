<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\LabCacheVersionsRecord;
use Illuminate\Database\Seeder;

final class LabCacheVersionsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (LabCacheVersionsRecord::query()->exists()) {
            return;
        }

        LabCacheVersionsRecord::factory()->count(2)->create();
    }
}
