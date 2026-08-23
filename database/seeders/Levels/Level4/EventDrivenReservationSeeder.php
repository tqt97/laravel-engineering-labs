<?php

namespace Database\Seeders\Levels\Level4;

use App\Models\Fixtures\Levels\Level4\EventDrivenReservationFixture;
use Illuminate\Database\Seeder;

final class EventDrivenReservationSeeder extends Seeder
{
    public function run(): void { EventDrivenReservationFixture::factory()->count(3)->create(); }
}
