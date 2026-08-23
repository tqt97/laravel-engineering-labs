<?php

namespace Database\Seeders\Domains\Blog;

use App\Models\Fixtures\Domains\Blog\CommentThreadingRecord;
use Illuminate\Database\Seeder;

final class CommentThreadingRecordSeeder extends Seeder
{
    public function run(): void { CommentThreadingRecord::factory()->count(3)->create(); }
}
