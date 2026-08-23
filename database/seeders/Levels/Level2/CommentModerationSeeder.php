<?php

namespace Database\Seeders\Levels\Level2;

use App\Models\Fixtures\Levels\Level2\CommentModerationFixture;
use Illuminate\Database\Seeder;

final class CommentModerationSeeder extends Seeder
{
    public function run(): void { CommentModerationFixture::factory()->count(3)->create(); }
}
