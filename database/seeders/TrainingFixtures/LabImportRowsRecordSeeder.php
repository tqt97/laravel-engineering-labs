<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\LabImportRowsRecord;
use Illuminate\Database\Seeder;

final class LabImportRowsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (LabImportRowsRecord::query()->exists()) {
            return;
        }

        LabImportRowsRecord::factory()->count(2)->create();
    }
}
