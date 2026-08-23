<?php

namespace Database\Seeders\Domains\Blog;

use App\Models\Fixtures\Domains\Blog\ContentModerationQueueRecord;
use Illuminate\Database\Seeder;

final class ContentModerationQueueRecordSeeder extends Seeder
{
    public function run(): void { ContentModerationQueueRecord::factory()->count(3)->create(); }
}
