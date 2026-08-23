<?php

namespace Database\Seeders\Levels\Level4;

use App\Models\Fixtures\Levels\Level4\DataPartitioningFixture;
use Illuminate\Database\Seeder;

final class DataPartitioningSeeder extends Seeder
{
    public function run(): void { DataPartitioningFixture::factory()->count(3)->create(); }
}
