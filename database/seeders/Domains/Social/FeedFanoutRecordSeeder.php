<?php

namespace Database\Seeders\Domains\Social;

use App\Models\Fixtures\Domains\Social\FeedFanoutRecord;
use Illuminate\Database\Seeder;

final class FeedFanoutRecordSeeder extends Seeder
{
    public function run(): void { FeedFanoutRecord::factory()->count(3)->create(); }
}
