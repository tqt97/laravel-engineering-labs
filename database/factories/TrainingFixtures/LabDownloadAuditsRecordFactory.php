<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\LabDownloadAuditsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<LabDownloadAuditsRecord> */
final class LabDownloadAuditsRecordFactory extends Factory
{
    protected $model = LabDownloadAuditsRecord::class;

    public function definition(): array
    {
        return [
            'file_key' => fake()->unique()->uuid(),
            'user_id' => 1,
            'decision' => 'pending',
            'expires_at' => null,
            'accessed_at' => null,
            'correlation_id' => null,
        ];
    }
}
