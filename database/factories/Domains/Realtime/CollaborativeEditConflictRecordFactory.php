<?php

namespace Database\Factories\Domains\Realtime;

use App\Models\Fixtures\Domains\Realtime\CollaborativeEditConflictRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

final class CollaborativeEditConflictRecordFactory extends Factory
{
    protected $model = CollaborativeEditConflictRecord::class;
    public function definition(): array
    {
        return ['business_key' => fake()->unique()->uuid(), 'state' => 'pending', 'version' => 1, 'context' => ['fixture' => true], 'effective_at' => now()];
    }
}
