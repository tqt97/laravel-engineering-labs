<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\LabIdempotencyRecordsRecord;
use Illuminate\Database\Seeder;

final class LabIdempotencyRecordsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (LabIdempotencyRecordsRecord::query()->exists()) {
            return;
        }

        LabIdempotencyRecordsRecord::factory()->count(2)->create();
    }
}
