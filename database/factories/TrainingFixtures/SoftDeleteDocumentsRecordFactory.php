<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\SoftDeleteDocumentsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<SoftDeleteDocumentsRecord> */
final class SoftDeleteDocumentsRecordFactory extends Factory
{
    protected $model = SoftDeleteDocumentsRecord::class;

    public function definition(): array
    {
        return [
            'slug' => fake()->word(),
            'title' => fake()->word(),
        ];
    }
}
