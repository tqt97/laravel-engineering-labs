<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\LabReconciliationItemsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<LabReconciliationItemsRecord> */
final class LabReconciliationItemsRecordFactory extends Factory
{
    protected $model = LabReconciliationItemsRecord::class;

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
