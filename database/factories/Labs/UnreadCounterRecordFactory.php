<?php

namespace Database\Factories\Labs;

use App\Models\Labs\UnreadCounterRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<UnreadCounterRecord> */
final class UnreadCounterRecordFactory extends Factory
{
    protected $model = UnreadCounterRecord::class;

    public function definition(): array
    {
        return [
            'user_id' => 1,
            'stream_key' => fake()->unique()->uuid(),
            'unread_count' => 0,
            'source_version' => 1,
            'reconciled_at' => null,
        ];
    }
}
