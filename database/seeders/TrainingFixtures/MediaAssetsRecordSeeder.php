<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\MediaAssetsRecord;
use Illuminate\Database\Seeder;

final class MediaAssetsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (MediaAssetsRecord::query()->exists()) {
            return;
        }

        MediaAssetsRecord::factory()->count(2)->create();
    }
}
