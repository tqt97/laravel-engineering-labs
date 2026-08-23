<?php

namespace Database\Factories\Domains\Logistics;

use App\Models\Fixtures\Domains\Logistics\DeliverySlotCapacityRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

final class DeliverySlotCapacityRecordFactory extends Factory
{
    protected $model = DeliverySlotCapacityRecord::class;
    public function definition(): array
    {
        return ['business_key' => fake()->unique()->uuid(), 'state' => 'pending', 'version' => 1, 'context' => ['fixture' => true], 'effective_at' => now()];
    }
}
