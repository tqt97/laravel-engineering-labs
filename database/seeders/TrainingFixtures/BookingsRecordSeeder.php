<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\BookingsRecord;
use Illuminate\Database\Seeder;

final class BookingsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (BookingsRecord::query()->exists()) {
            return;
        }

        BookingsRecord::factory()->count(2)->create();
    }
}
