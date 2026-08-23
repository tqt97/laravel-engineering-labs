<?php

namespace Database\Seeders\Domains\Media;

use App\Models\Fixtures\Domains\Media\PlaybackProgressRecord;
use Illuminate\Database\Seeder;

final class PlaybackProgressRecordSeeder extends Seeder
{
    public function run(): void { PlaybackProgressRecord::factory()->count(3)->create(); }
}
