<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\LabUploadChunksRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<LabUploadChunksRecord> */
final class LabUploadChunksRecordFactory extends Factory
{
    protected $model = LabUploadChunksRecord::class;

    public function definition(): array
    {
        return [
            'upload_id' => fake()->unique()->uuid(),
            'chunk_index' => 1,
            'checksum' => hash('sha256', fake()->uuid()),
            'size_bytes' => 1,
            'status' => 'pending',
        ];
    }
}
