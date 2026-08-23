<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\SlugArticlesRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<SlugArticlesRecord> */
final class SlugArticlesRecordFactory extends Factory
{
    protected $model = SlugArticlesRecord::class;

    public function definition(): array
    {
        return [
            'slug' => fake()->word(),
            'title' => fake()->word(),
        ];
    }
}
