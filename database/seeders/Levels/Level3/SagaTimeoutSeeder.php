<?php

namespace Database\Seeders\Levels\Level3;

use App\Models\Fixtures\Levels\Level3\SagaTimeoutFixture;
use Illuminate\Database\Seeder;

final class SagaTimeoutSeeder extends Seeder
{
    public function run(): void { SagaTimeoutFixture::factory()->count(3)->create(); }
}
