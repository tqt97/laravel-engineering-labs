<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\BookingRoomsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<BookingRoomsRecord> */
final class BookingRoomsRecordFactory extends Factory
{
    protected $model = BookingRoomsRecord::class;

    public function definition(): array
    {
        return [
            'code' => fake()->unique()->uuid(),
        ];
    }
}
