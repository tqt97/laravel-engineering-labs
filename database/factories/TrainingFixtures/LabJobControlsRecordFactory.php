<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\LabJobControlsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<LabJobControlsRecord> */
final class LabJobControlsRecordFactory extends Factory
{
    protected $model = LabJobControlsRecord::class;

    public function definition(): array
    {
        return [
            'job_key' => fake()->unique()->uuid(),
            'status' => 'pending',
            'cancel_requested' => false,
            'checkpoint' => 1,
            'cancel_requested_at' => null,
            'stopped_at' => null,
        ];
    }
}
