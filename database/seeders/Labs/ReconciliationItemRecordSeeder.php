<?php

namespace Database\Seeders\Labs;

use App\Models\Labs\ReconciliationItemRecord;
use Illuminate\Database\Seeder;

final class ReconciliationItemRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (ReconciliationItemRecord::query()->exists()) {
            return;
        }

        ReconciliationItemRecord::factory()->count(2)->create();
    }
}
