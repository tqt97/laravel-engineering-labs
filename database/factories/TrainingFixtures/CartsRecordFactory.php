<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\CartsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<CartsRecord> */
final class CartsRecordFactory extends Factory
{
    protected $model = CartsRecord::class;

    public function definition(): array
    {
        return [
            'user_id' => null,
            'status' => 'pending',
            'currency' => 'VND',
        ];
    }
}
