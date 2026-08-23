<?php

namespace Database\Factories\Levels\Level1;

use App\Models\Fixtures\Levels\Level1\WishlistFixture;
use Illuminate\Database\Eloquent\Factories\Factory;

final class WishlistFactory extends Factory
{
    protected $model = WishlistFixture::class;
    public function definition(): array
    {
        return [
            'user_id' => 1,
            'product_id' => 1,
            'added_at' => now(),
        ];
    }
}
