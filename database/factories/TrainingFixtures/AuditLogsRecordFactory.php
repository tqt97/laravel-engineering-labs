<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\AuditLogsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<AuditLogsRecord> */
final class AuditLogsRecordFactory extends Factory
{
    protected $model = AuditLogsRecord::class;

    public function definition(): array
    {
        return [
            'correlation_id' => null,
            'actor_id' => null,
            'action' => fake()->word(),
            'subject_type' => fake()->word(),
            'subject_id' => null,
            'before' => ['sample' => true],
            'after' => ['sample' => true],
            'context' => ['sample' => true],
            'created_at' => now(),
        ];
    }
}
