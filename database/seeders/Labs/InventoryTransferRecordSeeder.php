<?php

namespace Database\Seeders\Labs;

use App\Models\Labs\InventoryTransferRecord;
use Illuminate\Database\Seeder;

final class InventoryTransferRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (InventoryTransferRecord::query()->exists()) {
            return;
        }

        InventoryTransferRecord::factory()->count(2)->create();
    }
}
