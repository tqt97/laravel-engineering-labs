<?php

namespace Database\Seeders\Levels\Level3;

use App\Models\Fixtures\Levels\Level3\MultipartObjectUploadFixture;
use Illuminate\Database\Seeder;

final class MultipartObjectUploadSeeder extends Seeder
{
    public function run(): void { MultipartObjectUploadFixture::factory()->count(3)->create(); }
}
