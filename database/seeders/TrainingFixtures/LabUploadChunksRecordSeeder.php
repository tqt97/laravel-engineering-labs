<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\LabUploadChunksRecord;
use Illuminate\Database\Seeder;

final class LabUploadChunksRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (LabUploadChunksRecord::query()->exists()) {
            return;
        }

        LabUploadChunksRecord::factory()->count(2)->create();
    }
}
