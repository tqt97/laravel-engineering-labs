<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\ImportJobsRecord;
use Illuminate\Database\Seeder;

final class ImportJobsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (ImportJobsRecord::query()->exists()) {
            return;
        }

        ImportJobsRecord::factory()->count(2)->create();
    }
}
