<?php

namespace Database\Factories\Domains\Healthcare;

use App\Models\Fixtures\Domains\Healthcare\AppointmentReminderRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

final class AppointmentReminderRecordFactory extends Factory
{
    protected $model = AppointmentReminderRecord::class;
    public function definition(): array
    {
        return ['business_key' => fake()->unique()->uuid(), 'state' => 'pending', 'version' => 1, 'context' => ['fixture' => true], 'effective_at' => now()];
    }
}
