<?php

namespace Database\Factories\Levels\Level3;

use App\Models\Fixtures\Levels\Level3\GdprEraseVsLegalHoldFixture;
use Illuminate\Database\Eloquent\Factories\Factory;

final class GdprEraseVsLegalHoldFactory extends Factory
{
    protected $model = GdprEraseVsLegalHoldFixture::class;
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
