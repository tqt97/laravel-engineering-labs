<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\BulkJobItemsRecord;
use Illuminate\Database\Seeder;

final class BulkJobItemsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (BulkJobItemsRecord::query()->exists()) {
            return;
        }

        BulkJobItemsRecord::factory()->count(2)->create();
    }
}
