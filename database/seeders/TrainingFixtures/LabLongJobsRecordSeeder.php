<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\LabLongJobsRecord;
use Illuminate\Database\Seeder;

final class LabLongJobsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (LabLongJobsRecord::query()->exists()) {
            return;
        }

        LabLongJobsRecord::factory()->count(2)->create();
    }
}
