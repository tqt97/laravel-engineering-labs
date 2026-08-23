<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\LabApprovalDelegationsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<LabApprovalDelegationsRecord> */
final class LabApprovalDelegationsRecordFactory extends Factory
{
    protected $model = LabApprovalDelegationsRecord::class;

    public function definition(): array
    {
        return [
            'principal_id' => 1,
            'delegate_id' => 1,
            'starts_at' => now(),
            'ends_at' => now()->addHour(),
            'scope' => fake()->word(),
            'active' => false,
        ];
    }
}
