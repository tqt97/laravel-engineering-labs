<?php

namespace Database\Factories\Domains\Sportsbook;

use App\Models\Fixtures\Domains\Sportsbook\OddsSnapshotRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

final class OddsSnapshotRecordFactory extends Factory
{
    protected $model = OddsSnapshotRecord::class;
    public function definition(): array
    {
        return ['business_key' => fake()->unique()->uuid(), 'state' => 'pending', 'version' => 1, 'context' => ['fixture' => true], 'effective_at' => now()];
    }
}
