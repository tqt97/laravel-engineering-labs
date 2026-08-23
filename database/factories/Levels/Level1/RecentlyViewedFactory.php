<?php

namespace Database\Factories\Levels\Level1;

use App\Models\Fixtures\Levels\Level1\RecentlyViewedFixture;
use Illuminate\Database\Eloquent\Factories\Factory;

final class RecentlyViewedFactory extends Factory
{
    protected $model = RecentlyViewedFixture::class;
    public function definition(): array
    {
        return [
            'user_id' => 1,
            'product_id' => 1,
            'viewed_at' => now(),
        ];
    }
}
