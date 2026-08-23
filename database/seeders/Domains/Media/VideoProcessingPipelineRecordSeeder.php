<?php

namespace Database\Seeders\Domains\Media;

use App\Models\Fixtures\Domains\Media\VideoProcessingPipelineRecord;
use Illuminate\Database\Seeder;

final class VideoProcessingPipelineRecordSeeder extends Seeder
{
    public function run(): void { VideoProcessingPipelineRecord::factory()->count(3)->create(); }
}
