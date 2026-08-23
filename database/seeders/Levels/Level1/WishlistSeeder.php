<?php

namespace Database\Seeders\Levels\Level1;

use App\Models\Fixtures\Levels\Level1\WishlistFixture;
use Illuminate\Database\Seeder;

final class WishlistSeeder extends Seeder
{
    public function run(): void { WishlistFixture::factory()->count(3)->create(); }
}
