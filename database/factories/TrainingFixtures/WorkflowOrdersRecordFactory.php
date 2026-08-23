<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\WorkflowOrdersRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<WorkflowOrdersRecord> */
final class WorkflowOrdersRecordFactory extends Factory
{
    protected $model = WorkflowOrdersRecord::class;

    public function definition(): array
    {
        return [
            'status' => 'pending',
            'customer_id' => 1,
            'total_minor' => 2,
        ];
    }
}
