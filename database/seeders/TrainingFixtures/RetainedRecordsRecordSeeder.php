<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\RetainedRecordsRecord;
use Illuminate\Database\Seeder;

final class RetainedRecordsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (RetainedRecordsRecord::query()->exists()) {
            return;
        }

        RetainedRecordsRecord::factory()->count(2)->create();
    }
}
