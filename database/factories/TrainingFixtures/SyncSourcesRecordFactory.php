<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\SyncSourcesRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<SyncSourcesRecord> */
final class SyncSourcesRecordFactory extends Factory
{
    protected $model = SyncSourcesRecord::class;

    public function definition(): array
    {
        return [
            'provider' => 'demo-provider',
            'cursor' => fake()->word(),
            'last_synced_at' => null,
        ];
    }
}
