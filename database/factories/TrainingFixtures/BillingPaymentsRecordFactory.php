<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\BillingPaymentsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<BillingPaymentsRecord> */
final class BillingPaymentsRecordFactory extends Factory
{
    protected $model = BillingPaymentsRecord::class;

    public function definition(): array
    {
        return [
            'sales_order_id' => 1,
            'status' => 'pending',
            'amount_minor' => 125000,
        ];
    }
}
