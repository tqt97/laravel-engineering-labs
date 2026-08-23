<?php

namespace Database\Factories\Labs;

use App\Models\Labs\LongJobRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<LongJobRecord> */
final class LongJobRecordFactory extends Factory
{
    protected $model = LongJobRecord::class;

    public function definition(): array
    {
        return [
            'job_key' => fake()->uuid(),
            'type' => 'demo',
            'status' => 'pending',
            'total_units' => 100,
            'processed_units' => 0,
            'checkpoint' => 0,
            'finished_at' => null,
        ];
    }
}
