<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\EventOrdersRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<EventOrdersRecord> */
final class EventOrdersRecordFactory extends Factory
{
    protected $model = EventOrdersRecord::class;

    public function definition(): array
    {
        return [
            'status' => 'pending',
            'total_minor' => 2,
        ];
    }
}
