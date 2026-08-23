<?php

namespace Database\Factories\Labs;

use App\Models\Labs\ImportRowRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<ImportRowRecord> */
final class ImportRowRecordFactory extends Factory
{
    protected $model = ImportRowRecord::class;

    public function definition(): array
    {
        return [
            'batch_id' => fake()->uuid(),
            'row_number' => 1,
            'validation_status' => 'pending',
            'normalized_payload' => ['sample' => true],
            'errors' => ['sample' => true],
        ];
    }
}
