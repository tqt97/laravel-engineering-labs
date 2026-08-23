<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\OutboxEventsRecord;
use Illuminate\Database\Seeder;

final class OutboxEventsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (OutboxEventsRecord::query()->exists()) {
            return;
        }

        OutboxEventsRecord::factory()->count(2)->create();
    }
}
