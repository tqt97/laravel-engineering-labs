<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\PromotionsRecord;
use Illuminate\Database\Seeder;

final class PromotionsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (PromotionsRecord::query()->exists()) {
            return;
        }

        PromotionsRecord::factory()->count(2)->create();
    }
}
