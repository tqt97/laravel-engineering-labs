<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\BlobReferencesRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<BlobReferencesRecord> */
final class BlobReferencesRecordFactory extends Factory
{
    protected $model = BlobReferencesRecord::class;

    public function definition(): array
    {
        return [
            'content_blob_id' => 1,
            'owner_type' => fake()->word(),
            'owner_id' => 1,
        ];
    }
}
