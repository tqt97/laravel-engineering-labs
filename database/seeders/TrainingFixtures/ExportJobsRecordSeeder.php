<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\ExportJobsRecord;
use Illuminate\Database\Seeder;

final class ExportJobsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (ExportJobsRecord::query()->exists()) {
            return;
        }

        ExportJobsRecord::factory()->count(2)->create();
    }
}
