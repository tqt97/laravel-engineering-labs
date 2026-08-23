<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\ContentBlobsRecord;
use Illuminate\Database\Seeder;

final class ContentBlobsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (ContentBlobsRecord::query()->exists()) {
            return;
        }

        ContentBlobsRecord::factory()->count(2)->create();
    }
}
