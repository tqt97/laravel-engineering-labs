<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\LabDeleteBatchesRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<LabDeleteBatchesRecord> */
final class LabDeleteBatchesRecordFactory extends Factory
{
    protected $model = LabDeleteBatchesRecord::class;

    public function definition(): array
    {
        return [
            'batch_key' => fake()->unique()->uuid(),
            'actor_id' => null,
            'status' => 'pending',
            'undo_token_hash' => hash('sha256', fake()->uuid()),
            'item_count' => 2,
            'undo_expires_at' => now()->addHour(),
            'restored_at' => null,
        ];
    }
}
