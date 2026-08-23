<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\ProductsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<ProductsRecord> */
final class ProductsRecordFactory extends Factory
{
    protected $model = ProductsRecord::class;

    public function definition(): array
    {
        return [
            'sku' => fake()->word(),
            'name' => fake()->word(),
            'status' => 'pending',
            'category_id' => null,
            'price_minor' => 1,
            'search_text' => fake()->word(),
        ];
    }
}
