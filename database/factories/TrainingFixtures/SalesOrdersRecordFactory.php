<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\SalesOrdersRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<SalesOrdersRecord> */
final class SalesOrdersRecordFactory extends Factory
{
    protected $model = SalesOrdersRecord::class;

    public function definition(): array
    {
        return [
            'status' => 'pending',
            'total_minor' => 2,
        ];
    }
}
