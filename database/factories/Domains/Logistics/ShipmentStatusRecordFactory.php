<?php

namespace Database\Factories\Domains\Logistics;

use App\Models\Fixtures\Domains\Logistics\ShipmentStatusRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

final class ShipmentStatusRecordFactory extends Factory
{
    protected $model = ShipmentStatusRecord::class;
    public function definition(): array
    {
        return ['business_key' => fake()->unique()->uuid(), 'state' => 'pending', 'version' => 1, 'context' => ['fixture' => true], 'effective_at' => now()];
    }
}
