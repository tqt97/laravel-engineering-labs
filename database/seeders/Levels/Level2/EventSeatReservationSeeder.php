<?php

namespace Database\Seeders\Levels\Level2;

use App\Models\Fixtures\Levels\Level2\EventSeatReservationFixture;
use Illuminate\Database\Seeder;

final class EventSeatReservationSeeder extends Seeder
{
    public function run(): void { EventSeatReservationFixture::factory()->count(3)->create(); }
}
