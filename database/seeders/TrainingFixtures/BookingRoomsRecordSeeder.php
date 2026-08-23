<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\BookingRoomsRecord;
use Illuminate\Database\Seeder;

final class BookingRoomsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (BookingRoomsRecord::query()->exists()) {
            return;
        }

        BookingRoomsRecord::factory()->count(2)->create();
    }
}
