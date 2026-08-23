<?php

namespace Database\Seeders\Labs;

use App\Models\Labs\CouponRedemptionRecord;
use Illuminate\Database\Seeder;

final class CouponRedemptionRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (CouponRedemptionRecord::query()->exists()) {
            return;
        }

        CouponRedemptionRecord::factory()->count(2)->create();
    }
}
