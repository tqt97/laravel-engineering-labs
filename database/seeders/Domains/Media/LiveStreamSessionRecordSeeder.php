<?php

namespace Database\Seeders\Domains\Media;

use App\Models\Fixtures\Domains\Media\LiveStreamSessionRecord;
use Illuminate\Database\Seeder;

final class LiveStreamSessionRecordSeeder extends Seeder
{
    public function run(): void { LiveStreamSessionRecord::factory()->count(3)->create(); }
}
