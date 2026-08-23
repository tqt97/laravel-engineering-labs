<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\UserImportRowsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<UserImportRowsRecord> */
final class UserImportRowsRecordFactory extends Factory
{
    protected $model = UserImportRowsRecord::class;

    public function definition(): array
    {
        return [
            'user_import_id' => 1,
            'row_number' => 1,
            'status' => 'pending',
            'payload' => ['sample' => true],
            'errors' => ['sample' => true],
        ];
    }
}
