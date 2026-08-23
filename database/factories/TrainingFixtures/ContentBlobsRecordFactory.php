<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\ContentBlobsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<ContentBlobsRecord> */
final class ContentBlobsRecordFactory extends Factory
{
    protected $model = ContentBlobsRecord::class;

    public function definition(): array
    {
        return [
            'sha256' => fake()->word(),
            'size_bytes' => 1,
            'path' => fake()->word(),
            'reference_count' => 2,
        ];
    }
}
