<?php

namespace Database\Seeders\Levels\Level4;

use App\Models\Fixtures\Levels\Level4\WorkflowProcessManagerFixture;
use Illuminate\Database\Seeder;

final class WorkflowProcessManagerSeeder extends Seeder
{
    public function run(): void { WorkflowProcessManagerFixture::factory()->count(3)->create(); }
}
