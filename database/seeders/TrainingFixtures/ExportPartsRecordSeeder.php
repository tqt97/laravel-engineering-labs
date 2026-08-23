<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\ExportPartsRecord;
use Illuminate\Database\Seeder;

final class ExportPartsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (ExportPartsRecord::query()->exists()) {
            return;
        }

        ExportPartsRecord::factory()->count(2)->create();
    }
}
