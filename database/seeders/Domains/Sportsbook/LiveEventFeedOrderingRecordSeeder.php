<?php

namespace Database\Seeders\Domains\Sportsbook;

use App\Models\Fixtures\Domains\Sportsbook\LiveEventFeedOrderingRecord;
use Illuminate\Database\Seeder;

final class LiveEventFeedOrderingRecordSeeder extends Seeder
{
    public function run(): void { LiveEventFeedOrderingRecord::factory()->count(3)->create(); }
}
