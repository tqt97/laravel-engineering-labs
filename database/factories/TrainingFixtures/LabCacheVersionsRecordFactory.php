<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\LabCacheVersionsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<LabCacheVersionsRecord> */
final class LabCacheVersionsRecordFactory extends Factory
{
    protected $model = LabCacheVersionsRecord::class;

    public function definition(): array
    {
        return [
            'namespace' => fake()->word(),
            'entity_key' => fake()->unique()->uuid(),
            'version' => 1,
        ];
    }
}
