<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\UserImportsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<UserImportsRecord> */
final class UserImportsRecordFactory extends Factory
{
    protected $model = UserImportsRecord::class;

    public function definition(): array
    {
        return [
            'status' => 'pending',
            'source_path' => fake()->word(),
            'total_rows' => 2,
            'processed_rows' => 1,
            'failed_rows' => 1,
        ];
    }
}
