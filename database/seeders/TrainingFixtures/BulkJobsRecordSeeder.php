<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\BulkJobsRecord;
use Illuminate\Database\Seeder;

final class BulkJobsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (BulkJobsRecord::query()->exists()) {
            return;
        }

        BulkJobsRecord::factory()->count(2)->create();
    }
}
