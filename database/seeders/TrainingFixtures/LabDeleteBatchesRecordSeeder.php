<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\LabDeleteBatchesRecord;
use Illuminate\Database\Seeder;

final class LabDeleteBatchesRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (LabDeleteBatchesRecord::query()->exists()) {
            return;
        }

        LabDeleteBatchesRecord::factory()->count(2)->create();
    }
}
