<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\SyncSourcesRecord;
use Illuminate\Database\Seeder;

final class SyncSourcesRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (SyncSourcesRecord::query()->exists()) {
            return;
        }

        SyncSourcesRecord::factory()->count(2)->create();
    }
}
