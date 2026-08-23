<?php

namespace Database\Factories\Labs;

use App\Models\Labs\NotificationPreferenceRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<NotificationPreferenceRecord> */
final class NotificationPreferenceRecordFactory extends Factory
{
    protected $model = NotificationPreferenceRecord::class;

    public function definition(): array
    {
        return [
            'scope_type' => 'user',
            'scope_key' => fake()->unique()->uuid(),
            'event_key' => 'order.updated',
            'channel' => 'email',
            'decision' => 'pending',
        ];
    }
}
