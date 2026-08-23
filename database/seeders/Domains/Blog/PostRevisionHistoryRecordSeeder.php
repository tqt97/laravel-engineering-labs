<?php

namespace Database\Seeders\Domains\Blog;

use App\Models\Fixtures\Domains\Blog\PostRevisionHistoryRecord;
use Illuminate\Database\Seeder;

final class PostRevisionHistoryRecordSeeder extends Seeder
{
    public function run(): void { PostRevisionHistoryRecord::factory()->count(3)->create(); }
}
