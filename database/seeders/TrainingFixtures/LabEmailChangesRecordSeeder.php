<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\LabEmailChangesRecord;
use Illuminate\Database\Seeder;

final class LabEmailChangesRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (LabEmailChangesRecord::query()->exists()) {
            return;
        }

        LabEmailChangesRecord::factory()->count(2)->create();
    }
}
