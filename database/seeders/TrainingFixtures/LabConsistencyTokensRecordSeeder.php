<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\LabConsistencyTokensRecord;
use Illuminate\Database\Seeder;

final class LabConsistencyTokensRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (LabConsistencyTokensRecord::query()->exists()) {
            return;
        }

        LabConsistencyTokensRecord::factory()->count(2)->create();
    }
}
