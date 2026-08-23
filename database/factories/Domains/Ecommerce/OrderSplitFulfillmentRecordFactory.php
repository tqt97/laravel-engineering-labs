<?php

namespace Database\Factories\Domains\Ecommerce;

use App\Models\Fixtures\Domains\Ecommerce\OrderSplitFulfillmentRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

final class OrderSplitFulfillmentRecordFactory extends Factory
{
    protected $model = OrderSplitFulfillmentRecord::class;
    public function definition(): array
    {
        return ['business_key' => fake()->unique()->uuid(), 'state' => 'pending', 'version' => 1, 'context' => ['fixture' => true], 'effective_at' => now()];
    }
}
