<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\FeedItemsRecord;
use Illuminate\Database\Seeder;

final class FeedItemsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (FeedItemsRecord::query()->exists()) {
            return;
        }

        FeedItemsRecord::factory()->count(2)->create();
    }
}
