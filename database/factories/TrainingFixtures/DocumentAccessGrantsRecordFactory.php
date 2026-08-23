<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\DocumentAccessGrantsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<DocumentAccessGrantsRecord> */
final class DocumentAccessGrantsRecordFactory extends Factory
{
    protected $model = DocumentAccessGrantsRecord::class;

    public function definition(): array
    {
        return [
            'document_id' => 1,
            'principal_id' => 1,
            'principal_type' => '127.0.0.1',
            'permission' => fake()->word(),
            'expires_at' => null,
        ];
    }
}
