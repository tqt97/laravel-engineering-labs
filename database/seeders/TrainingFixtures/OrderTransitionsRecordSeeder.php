<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\OrderTransitionsRecord;
use Illuminate\Database\Seeder;

final class OrderTransitionsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (OrderTransitionsRecord::query()->exists()) {
            return;
        }

        OrderTransitionsRecord::factory()->count(2)->create();
    }
}
