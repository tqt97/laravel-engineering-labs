<?php

namespace Database\Factories\Domains\Saas;

use App\Models\Fixtures\Domains\Saas\PlanChangeProrationRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

final class PlanChangeProrationRecordFactory extends Factory
{
    protected $model = PlanChangeProrationRecord::class;
    public function definition(): array
    {
        return ['business_key' => fake()->unique()->uuid(), 'state' => 'pending', 'version' => 1, 'context' => ['fixture' => true], 'effective_at' => now()];
    }
}
