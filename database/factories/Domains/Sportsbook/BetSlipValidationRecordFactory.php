<?php

namespace Database\Factories\Domains\Sportsbook;

use App\Models\Fixtures\Domains\Sportsbook\BetSlipValidationRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

final class BetSlipValidationRecordFactory extends Factory
{
    protected $model = BetSlipValidationRecord::class;
    public function definition(): array
    {
        return ['business_key' => fake()->unique()->uuid(), 'state' => 'pending', 'version' => 1, 'context' => ['fixture' => true], 'effective_at' => now()];
    }
}
