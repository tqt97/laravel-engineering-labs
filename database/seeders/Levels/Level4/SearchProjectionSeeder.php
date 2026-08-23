<?php

namespace Database\Seeders\Levels\Level4;

use App\Models\Fixtures\Levels\Level4\SearchProjectionFixture;
use Illuminate\Database\Seeder;

final class SearchProjectionSeeder extends Seeder
{
    public function run(): void { SearchProjectionFixture::factory()->count(3)->create(); }
}
