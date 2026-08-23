<?php

namespace Database\Seeders\Levels\Level2;

use App\Models\Fixtures\Levels\Level2\OrderCancellationWindowFixture;
use Illuminate\Database\Seeder;

final class OrderCancellationWindowSeeder extends Seeder
{
    public function run(): void { OrderCancellationWindowFixture::factory()->count(3)->create(); }
}
