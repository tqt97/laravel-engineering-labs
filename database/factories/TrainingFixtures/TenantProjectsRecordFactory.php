<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\TenantProjectsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<TenantProjectsRecord> */
final class TenantProjectsRecordFactory extends Factory
{
    protected $model = TenantProjectsRecord::class;

    public function definition(): array
    {
        return [
            'tenant_id' => 1,
            'code' => fake()->unique()->uuid(),
            'name' => fake()->word(),
        ];
    }
}
