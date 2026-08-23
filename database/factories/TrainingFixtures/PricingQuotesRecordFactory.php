<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\PricingQuotesRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<PricingQuotesRecord> */
final class PricingQuotesRecordFactory extends Factory
{
    protected $model = PricingQuotesRecord::class;

    public function definition(): array
    {
        return [
            'public_id' => fake()->unique()->uuid(),
            'currency' => 'VND',
            'subtotal_minor' => 2,
            'discount_minor' => 2,
            'total_minor' => 2,
            'breakdown' => ['sample' => true],
        ];
    }
}
