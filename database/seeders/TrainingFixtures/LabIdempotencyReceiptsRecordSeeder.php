<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\LabIdempotencyReceiptsRecord;
use Illuminate\Database\Seeder;

final class LabIdempotencyReceiptsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (LabIdempotencyReceiptsRecord::query()->exists()) {
            return;
        }

        LabIdempotencyReceiptsRecord::factory()->count(2)->create();
    }
}
