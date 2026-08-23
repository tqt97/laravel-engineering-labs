<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\SagaStepsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<SagaStepsRecord> */
final class SagaStepsRecordFactory extends Factory
{
    protected $model = SagaStepsRecord::class;

    public function definition(): array
    {
        return [
            'order_saga_id' => 1,
            'step' => fake()->word(),
            'status' => 'pending',
            'message_id' => null,
            'result' => ['sample' => true],
        ];
    }
}
