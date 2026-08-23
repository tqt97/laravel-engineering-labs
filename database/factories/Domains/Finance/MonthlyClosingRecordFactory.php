<?php

namespace Database\Factories\Domains\Finance;

use App\Models\Fixtures\Domains\Finance\MonthlyClosingRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

final class MonthlyClosingRecordFactory extends Factory
{
    protected $model = MonthlyClosingRecord::class;
    public function definition(): array
    {
        return ['business_key' => fake()->unique()->uuid(), 'state' => 'pending', 'version' => 1, 'context' => ['fixture' => true], 'effective_at' => now()];
    }
}
