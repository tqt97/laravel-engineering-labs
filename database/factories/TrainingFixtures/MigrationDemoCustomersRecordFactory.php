<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\MigrationDemoCustomersRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<MigrationDemoCustomersRecord> */
final class MigrationDemoCustomersRecordFactory extends Factory
{
    protected $model = MigrationDemoCustomersRecord::class;

    public function definition(): array
    {
        return [
            'full_name' => fake()->word(),
            'first_name' => fake()->word(),
            'last_name' => fake()->word(),
            'backfilled_at' => null,
        ];
    }
}
