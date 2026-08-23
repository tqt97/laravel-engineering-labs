<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\LabCouponRedemptionsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<LabCouponRedemptionsRecord> */
final class LabCouponRedemptionsRecordFactory extends Factory
{
    protected $model = LabCouponRedemptionsRecord::class;

    public function definition(): array
    {
        return [
            'coupon_code' => fake()->unique()->uuid(),
            'order_key' => fake()->unique()->uuid(),
            'user_id' => null,
            'status' => 'pending',
        ];
    }
}
