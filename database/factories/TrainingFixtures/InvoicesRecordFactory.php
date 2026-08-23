<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\InvoicesRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<InvoicesRecord> */
final class InvoicesRecordFactory extends Factory
{
    protected $model = InvoicesRecord::class;

    public function definition(): array
    {
        return [
            'number' => fake()->word(),
            'customer_id' => 1,
            'currency' => 'VND',
            'subtotal_minor' => 2,
            'tax_minor' => 1,
            'total_minor' => 2,
            'status' => 'pending',
            'issued_at' => null,
            'customer_snapshot' => ['sample' => true],
        ];
    }
}
