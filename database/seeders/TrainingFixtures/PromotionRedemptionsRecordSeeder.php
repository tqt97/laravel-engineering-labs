<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\PromotionRedemptionsRecord;
use Illuminate\Database\Seeder;

final class PromotionRedemptionsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (PromotionRedemptionsRecord::query()->exists()) {
            return;
        }

        PromotionRedemptionsRecord::factory()->count(2)->create();
    }
}
