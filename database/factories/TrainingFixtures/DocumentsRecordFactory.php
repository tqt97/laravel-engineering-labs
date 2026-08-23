<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\DocumentsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<DocumentsRecord> */
final class DocumentsRecordFactory extends Factory
{
    protected $model = DocumentsRecord::class;

    public function definition(): array
    {
        return [
            'title' => fake()->word(),
            'owner_id' => 1,
            'classification' => fake()->word(),
        ];
    }
}
