<?php

namespace Database\Factories\Domains\Finance;

use App\Models\Fixtures\Domains\Finance\BankStatementReconciliationRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

final class BankStatementReconciliationRecordFactory extends Factory
{
    protected $model = BankStatementReconciliationRecord::class;
    public function definition(): array
    {
        return ['business_key' => fake()->unique()->uuid(), 'state' => 'pending', 'version' => 1, 'context' => ['fixture' => true], 'effective_at' => now()];
    }
}
