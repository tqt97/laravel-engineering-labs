<?php

namespace Database\Factories\Domains\Sportsbook;

use App\Models\Fixtures\Domains\Sportsbook\SettlementLedgerRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

final class SettlementLedgerRecordFactory extends Factory
{
    protected $model = SettlementLedgerRecord::class;
    public function definition(): array
    {
        return ['business_key' => fake()->unique()->uuid(), 'state' => 'pending', 'version' => 1, 'context' => ['fixture' => true], 'effective_at' => now()];
    }
}
