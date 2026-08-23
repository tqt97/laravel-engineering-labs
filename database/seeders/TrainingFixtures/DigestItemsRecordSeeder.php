<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\DigestItemsRecord;
use Illuminate\Database\Seeder;

final class DigestItemsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (DigestItemsRecord::query()->exists()) {
            return;
        }

        DigestItemsRecord::factory()->count(2)->create();
    }
}
