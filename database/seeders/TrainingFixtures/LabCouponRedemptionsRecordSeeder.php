<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\LabCouponRedemptionsRecord;
use Illuminate\Database\Seeder;

final class LabCouponRedemptionsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (LabCouponRedemptionsRecord::query()->exists()) {
            return;
        }

        LabCouponRedemptionsRecord::factory()->count(2)->create();
    }
}
