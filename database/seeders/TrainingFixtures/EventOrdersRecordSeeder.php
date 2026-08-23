<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\EventOrdersRecord;
use Illuminate\Database\Seeder;

final class EventOrdersRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (EventOrdersRecord::query()->exists()) {
            return;
        }

        EventOrdersRecord::factory()->count(2)->create();
    }
}
