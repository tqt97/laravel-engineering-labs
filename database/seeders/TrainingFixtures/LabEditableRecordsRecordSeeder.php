<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\LabEditableRecordsRecord;
use Illuminate\Database\Seeder;

final class LabEditableRecordsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (LabEditableRecordsRecord::query()->exists()) {
            return;
        }

        LabEditableRecordsRecord::factory()->count(2)->create();
    }
}
