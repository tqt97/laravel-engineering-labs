<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\ApprovalStepsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<ApprovalStepsRecord> */
final class ApprovalStepsRecordFactory extends Factory
{
    protected $model = ApprovalStepsRecord::class;

    public function definition(): array
    {
        return [
            'approval_request_id' => 1,
            'step_no' => 1,
            'role' => fake()->word(),
            'approver_id' => null,
            'status' => 'pending',
            'decided_at' => null,
        ];
    }
}
