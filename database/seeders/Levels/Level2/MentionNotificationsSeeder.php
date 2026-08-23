<?php

namespace Database\Seeders\Levels\Level2;

use App\Models\Fixtures\Levels\Level2\MentionNotificationsFixture;
use Illuminate\Database\Seeder;

final class MentionNotificationsSeeder extends Seeder
{
    public function run(): void { MentionNotificationsFixture::factory()->count(3)->create(); }
}
