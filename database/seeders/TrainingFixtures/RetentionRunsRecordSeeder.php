<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\RetentionRunsRecord;
use Illuminate\Database\Seeder;

final class RetentionRunsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (RetentionRunsRecord::query()->exists()) {
            return;
        }

        RetentionRunsRecord::factory()->count(2)->create();
    }
}
