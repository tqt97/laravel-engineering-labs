<?php

namespace Database\Seeders\Levels\Level2;

use App\Models\Fixtures\Levels\Level2\ImageProcessingJobsFixture;
use Illuminate\Database\Seeder;

final class ImageProcessingJobsSeeder extends Seeder
{
    public function run(): void { ImageProcessingJobsFixture::factory()->count(3)->create(); }
}
