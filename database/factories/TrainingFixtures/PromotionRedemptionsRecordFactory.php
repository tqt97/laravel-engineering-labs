<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\PromotionRedemptionsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<PromotionRedemptionsRecord> */
final class PromotionRedemptionsRecordFactory extends Factory
{
    protected $model = PromotionRedemptionsRecord::class;

    public function definition(): array
    {
        return [
            'promotion_id' => 1,
            'user_id' => 1,
            'order_id' => 1,
            'discount_minor' => 2,
        ];
    }
}
