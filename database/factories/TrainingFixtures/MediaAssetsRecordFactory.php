<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\MediaAssetsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<MediaAssetsRecord> */
final class MediaAssetsRecordFactory extends Factory
{
    protected $model = MediaAssetsRecord::class;

    public function definition(): array
    {
        return [
            'disk' => fake()->word(),
            'path' => fake()->word(),
            'mime_type' => fake()->word(),
            'size_bytes' => 1,
            'sha256' => fake()->word(),
            'status' => 'pending',
            'metadata' => ['sample' => true],
        ];
    }
}
