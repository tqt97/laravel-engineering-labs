<?php

namespace Database\Seeders\Levels\Level1;

use App\Models\Fixtures\Levels\Level1\TaggingBaiVietFixture;
use Illuminate\Database\Seeder;

final class TaggingBaiVietSeeder extends Seeder
{
    public function run(): void { TaggingBaiVietFixture::factory()->count(3)->create(); }
}
