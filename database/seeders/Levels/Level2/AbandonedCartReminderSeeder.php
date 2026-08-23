<?php

namespace Database\Seeders\Levels\Level2;

use App\Models\Fixtures\Levels\Level2\AbandonedCartReminderFixture;
use Illuminate\Database\Seeder;

final class AbandonedCartReminderSeeder extends Seeder
{
    public function run(): void { AbandonedCartReminderFixture::factory()->count(3)->create(); }
}
