<?php

namespace Database\Factories\Domains\Saas;

use App\Models\Fixtures\Domains\Saas\SubscriptionSeatLimitRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

final class SubscriptionSeatLimitRecordFactory extends Factory
{
    protected $model = SubscriptionSeatLimitRecord::class;
    public function definition(): array
    {
        return ['business_key' => fake()->unique()->uuid(), 'state' => 'pending', 'version' => 1, 'context' => ['fixture' => true], 'effective_at' => now()];
    }
}
