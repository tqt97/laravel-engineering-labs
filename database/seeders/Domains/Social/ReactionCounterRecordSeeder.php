<?php

namespace Database\Seeders\Domains\Social;

use App\Models\Fixtures\Domains\Social\ReactionCounterRecord;
use Illuminate\Database\Seeder;

final class ReactionCounterRecordSeeder extends Seeder
{
    public function run(): void { ReactionCounterRecord::factory()->count(3)->create(); }
}
