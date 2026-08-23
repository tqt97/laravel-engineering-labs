<?php

namespace Database\Seeders\Levels\Level3;

use App\Models\Fixtures\Levels\Level3\EventSchemaVersioningFixture;
use Illuminate\Database\Seeder;

final class EventSchemaVersioningSeeder extends Seeder
{
    public function run(): void { EventSchemaVersioningFixture::factory()->count(3)->create(); }
}
