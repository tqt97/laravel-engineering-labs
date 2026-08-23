<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\InventoryStocksRecord;
use Illuminate\Database\Seeder;

final class InventoryStocksRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (InventoryStocksRecord::query()->exists()) {
            return;
        }

        InventoryStocksRecord::factory()->count(2)->create();
    }
}
