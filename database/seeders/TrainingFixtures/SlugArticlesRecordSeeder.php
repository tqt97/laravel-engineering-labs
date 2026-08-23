<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\SlugArticlesRecord;
use Illuminate\Database\Seeder;

final class SlugArticlesRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (SlugArticlesRecord::query()->exists()) {
            return;
        }

        SlugArticlesRecord::factory()->count(2)->create();
    }
}
