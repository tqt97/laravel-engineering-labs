<?php

namespace Database\Seeders\Domains\Blog;

use App\Models\Fixtures\Domains\Blog\ScheduledPublishingRecord;
use Illuminate\Database\Seeder;

final class ScheduledPublishingRecordSeeder extends Seeder
{
    public function run(): void { ScheduledPublishingRecord::factory()->count(3)->create(); }
}
