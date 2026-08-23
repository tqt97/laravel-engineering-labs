<?php

namespace Database\Seeders\Levels\Level1;

use App\Models\Fixtures\Levels\Level1\DraftPublishBaiVietFixture;
use Illuminate\Database\Seeder;

final class DraftPublishBaiVietSeeder extends Seeder
{
    public function run(): void { DraftPublishBaiVietFixture::factory()->count(3)->create(); }
}
