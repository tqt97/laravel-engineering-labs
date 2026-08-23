<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\SyncRecordsRecord;
use Illuminate\Database\Seeder;

final class SyncRecordsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (SyncRecordsRecord::query()->exists()) {
            return;
        }

        SyncRecordsRecord::factory()->count(2)->create();
    }
}
