<?php

namespace Database\Seeders\Labs;

use App\Models\Labs\LongJobRecord;
use Illuminate\Database\Seeder;

final class LongJobRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (LongJobRecord::query()->exists()) {
            return;
        }

        LongJobRecord::factory()->count(2)->create();
    }
}
