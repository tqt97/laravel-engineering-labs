<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\DigestItemsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<DigestItemsRecord> */
final class DigestItemsRecordFactory extends Factory
{
    protected $model = DigestItemsRecord::class;

    public function definition(): array
    {
        return [
            'digest_bucket_id' => 1,
            'notification_id' => fake()->word(),
            'payload' => ['sample' => true],
        ];
    }
}
