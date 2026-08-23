<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\BookingsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<BookingsRecord> */
final class BookingsRecordFactory extends Factory
{
    protected $model = BookingsRecord::class;

    public function definition(): array
    {
        return [
            'booking_room_id' => 1,
            'user_id' => 1,
            'starts_at' => now(),
            'ends_at' => now()->addHour(),
            'status' => 'pending',
            'version' => 1,
        ];
    }
}
