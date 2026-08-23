<?php

namespace Database\Factories\Labs;

use App\Models\Labs\JobControlRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<JobControlRecord> */
final class JobControlRecordFactory extends Factory
{
    protected $model = JobControlRecord::class;

    public function definition(): array
    {
        return [
            'job_key' => fake()->uuid(),
            'status' => 'pending',
            'cancel_requested' => false,
            'checkpoint' => 0,
            'cancel_requested_at' => null,
            'stopped_at' => null,
        ];
    }
}
