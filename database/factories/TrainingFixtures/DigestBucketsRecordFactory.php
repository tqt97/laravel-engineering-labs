<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\DigestBucketsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<DigestBucketsRecord> */
final class DigestBucketsRecordFactory extends Factory
{
    protected $model = DigestBucketsRecord::class;

    public function definition(): array
    {
        return [
            'user_id' => 1,
            'policy' => fake()->word(),
            'window_start' => now(),
            'window_end' => now(),
            'status' => 'pending',
        ];
    }
}
