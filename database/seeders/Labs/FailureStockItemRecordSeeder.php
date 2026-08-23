<?php

namespace Database\Seeders\Labs;

use App\Models\Labs\FailureStockItemRecord;
use Illuminate\Database\Seeder;

final class FailureStockItemRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (FailureStockItemRecord::query()->exists()) {
            return;
        }

        FailureStockItemRecord::factory()->count(2)->create();
    }
}
