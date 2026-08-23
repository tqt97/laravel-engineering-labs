<?php

namespace Database\Seeders\Levels\Level3;

use App\Models\Fixtures\Levels\Level3\WebhookKeyRotationFixture;
use Illuminate\Database\Seeder;

final class WebhookKeyRotationSeeder extends Seeder
{
    public function run(): void { WebhookKeyRotationFixture::factory()->count(3)->create(); }
}
