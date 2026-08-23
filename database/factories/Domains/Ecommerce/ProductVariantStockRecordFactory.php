<?php

namespace Database\Factories\Domains\Ecommerce;

use App\Models\Fixtures\Domains\Ecommerce\ProductVariantStockRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

final class ProductVariantStockRecordFactory extends Factory
{
    protected $model = ProductVariantStockRecord::class;
    public function definition(): array
    {
        return ['business_key' => fake()->unique()->uuid(), 'state' => 'pending', 'version' => 1, 'context' => ['fixture' => true], 'effective_at' => now()];
    }
}
