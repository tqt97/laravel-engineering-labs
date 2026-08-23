<?php

namespace Database\Seeders\Levels\Level2;

use App\Models\Fixtures\Levels\Level2\ReturnRefundWorkflowFixture;
use Illuminate\Database\Seeder;

final class ReturnRefundWorkflowSeeder extends Seeder
{
    public function run(): void { ReturnRefundWorkflowFixture::factory()->count(3)->create(); }
}
