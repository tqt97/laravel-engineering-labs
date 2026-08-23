<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\PaymentsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<PaymentsRecord> */
final class PaymentsRecordFactory extends Factory
{
    protected $model = PaymentsRecord::class;

    public function definition(): array
    {
        return [
            'public_id' => fake()->unique()->uuid(),
            'order_id' => 1,
            'provider' => 'demo-provider',
            'status' => 'pending',
            'currency' => 'VND',
            'amount_minor' => 125000,
            'provider_payment_id' => null,
        ];
    }
}
