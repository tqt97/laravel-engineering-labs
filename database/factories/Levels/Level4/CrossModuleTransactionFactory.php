<?php

namespace Database\Factories\Levels\Level4;

use App\Models\Fixtures\Levels\Level4\CrossModuleTransactionFixture;
use Illuminate\Database\Eloquent\Factories\Factory;

final class CrossModuleTransactionFactory extends Factory
{
    protected $model = CrossModuleTransactionFixture::class;
    public function definition(): array
    {
        return [
            'business_key' => 'demo-' . fake()->unique()->numerify('####'),
            'status' => 'demo-' . fake()->unique()->numerify('####'),
            'version' => 1,
            'payload' => [],
        ];
    }
}
