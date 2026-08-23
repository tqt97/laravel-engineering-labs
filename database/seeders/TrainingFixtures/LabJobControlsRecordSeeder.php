<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\LabJobControlsRecord;
use Illuminate\Database\Seeder;

final class LabJobControlsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (LabJobControlsRecord::query()->exists()) {
            return;
        }

        LabJobControlsRecord::factory()->count(2)->create();
    }
}
