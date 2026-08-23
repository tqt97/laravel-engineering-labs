<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\TenantsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<TenantsRecord> */
final class TenantsRecordFactory extends Factory
{
    protected $model = TenantsRecord::class;

    public function definition(): array
    {
        return [
            'key' => fake()->unique()->uuid(),
        ];
    }
}
