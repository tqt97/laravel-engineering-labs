<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\SyncRecordsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<SyncRecordsRecord> */
final class SyncRecordsRecordFactory extends Factory
{
    protected $model = SyncRecordsRecord::class;

    public function definition(): array
    {
        return [
            'sync_source_id' => 1,
            'external_id' => fake()->word(),
            'entity_type' => fake()->word(),
            'payload_hash' => hash('sha256', fake()->uuid()),
            'canonical_payload' => ['sample' => true],
        ];
    }
}
