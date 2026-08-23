<?php

namespace Database\Factories\Labs;

use App\Models\Labs\ReconciliationItemRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<ReconciliationItemRecord> */
final class ReconciliationItemRecordFactory extends Factory
{
    protected $model = ReconciliationItemRecord::class;

    public function definition(): array
    {
        return [
            'provider' => 'demo-provider',
            'provider_reference' => fake()->unique()->uuid(),
            'local_reference' => fake()->unique()->uuid(),
            'amount_minor' => 125000,
            'currency' => 'VND',
            'status' => 'pending',
            'evidence' => ['sample' => true],
        ];
    }
}
