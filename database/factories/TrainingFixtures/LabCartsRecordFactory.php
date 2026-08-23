<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\LabCartsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<LabCartsRecord> */
final class LabCartsRecordFactory extends Factory
{
    protected $model = LabCartsRecord::class;

    public function definition(): array
    {
        return [
            'cart_key' => fake()->unique()->uuid(),
            'user_id' => null,
            'status' => 'pending',
            'pricing_version' => 1,
            'expires_at' => now()->addHour(),
            'revalidated_at' => null,
        ];
    }
}
