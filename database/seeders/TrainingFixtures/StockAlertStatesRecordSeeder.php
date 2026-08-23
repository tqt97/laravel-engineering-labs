<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\StockAlertStatesRecord;
use Illuminate\Database\Seeder;

final class StockAlertStatesRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (StockAlertStatesRecord::query()->exists()) {
            return;
        }

        StockAlertStatesRecord::factory()->count(2)->create();
    }
}
