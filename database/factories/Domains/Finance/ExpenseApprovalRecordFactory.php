<?php

namespace Database\Factories\Domains\Finance;

use App\Models\Fixtures\Domains\Finance\ExpenseApprovalRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

final class ExpenseApprovalRecordFactory extends Factory
{
    protected $model = ExpenseApprovalRecord::class;
    public function definition(): array
    {
        return ['business_key' => fake()->unique()->uuid(), 'state' => 'pending', 'version' => 1, 'context' => ['fixture' => true], 'effective_at' => now()];
    }
}
