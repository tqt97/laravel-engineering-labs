<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\LabDownloadAuditsRecord;
use Illuminate\Database\Seeder;

final class LabDownloadAuditsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (LabDownloadAuditsRecord::query()->exists()) {
            return;
        }

        LabDownloadAuditsRecord::factory()->count(2)->create();
    }
}
