<?php

namespace Database\Factories\Domains\Healthcare;

use App\Models\Fixtures\Domains\Healthcare\DoctorSlotBookingRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

final class DoctorSlotBookingRecordFactory extends Factory
{
    protected $model = DoctorSlotBookingRecord::class;
    public function definition(): array
    {
        return ['business_key' => fake()->unique()->uuid(), 'state' => 'pending', 'version' => 1, 'context' => ['fixture' => true], 'effective_at' => now()];
    }
}
