<?php

namespace Database\Factories\Labs;

use App\Models\Labs\DeleteBatchRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<DeleteBatchRecord> */
final class DeleteBatchRecordFactory extends Factory
{
    protected $model = DeleteBatchRecord::class;

    public function definition(): array
    {
        return [
            'batch_key' => fake()->uuid(),
            'actor_id' => 1,
            'status' => 'pending',
            'undo_token_hash' => hash('sha256', fake()->uuid()),
            'item_count' => 2,
            'undo_expires_at' => now()->addHour(),
            'restored_at' => null,
        ];
    }
}
