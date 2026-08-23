<?php

namespace Database\Factories\Domains\Finance;

use App\Models\Fixtures\Domains\Finance\WalletLedgerRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

final class WalletLedgerRecordFactory extends Factory
{
    protected $model = WalletLedgerRecord::class;
    public function definition(): array
    {
        return ['business_key' => fake()->unique()->uuid(), 'state' => 'pending', 'version' => 1, 'context' => ['fixture' => true], 'effective_at' => now()];
    }
}
