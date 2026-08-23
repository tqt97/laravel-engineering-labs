<?php

namespace Database\Seeders\Domains\Social;

use App\Models\Fixtures\Domains\Social\ContentReportModerationRecord;
use Illuminate\Database\Seeder;

final class ContentReportModerationRecordSeeder extends Seeder
{
    public function run(): void { ContentReportModerationRecord::factory()->count(3)->create(); }
}
