<?php

namespace Database\Seeders\Levels\Level2;

use App\Models\Fixtures\Levels\Level2\RefundIdempotencyFixture;
use Illuminate\Database\Seeder;

final class RefundIdempotencySeeder extends Seeder
{
    public function run(): void { RefundIdempotencyFixture::factory()->count(3)->create(); }
}
