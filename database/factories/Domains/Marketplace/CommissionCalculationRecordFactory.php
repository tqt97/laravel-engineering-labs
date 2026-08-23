<?php

namespace Database\Factories\Domains\Marketplace;

use App\Models\Fixtures\Domains\Marketplace\CommissionCalculationRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

final class CommissionCalculationRecordFactory extends Factory
{
    protected $model = CommissionCalculationRecord::class;
    public function definition(): array
    {
        return ['business_key' => fake()->unique()->uuid(), 'state' => 'pending', 'version' => 1, 'context' => ['fixture' => true], 'effective_at' => now()];
    }
}
