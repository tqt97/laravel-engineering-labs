<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\NumberSequencesRecord;
use Illuminate\Database\Seeder;

final class NumberSequencesRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (NumberSequencesRecord::query()->exists()) {
            return;
        }

        NumberSequencesRecord::factory()->count(2)->create();
    }
}
