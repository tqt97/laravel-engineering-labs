<?php

namespace Database\Factories\Labs;

use App\Models\Labs\CouponRedemptionRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<CouponRedemptionRecord> */
final class CouponRedemptionRecordFactory extends Factory
{
    protected $model = CouponRedemptionRecord::class;

    public function definition(): array
    {
        return [
            'coupon_code' => fake()->unique()->uuid(),
            'order_key' => fake()->unique()->uuid(),
            'user_id' => 1,
            'status' => 'pending',
        ];
    }
}
