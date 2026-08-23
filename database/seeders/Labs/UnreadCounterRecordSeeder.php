<?php

namespace Database\Seeders\Labs;

use App\Models\Labs\UnreadCounterRecord;
use Illuminate\Database\Seeder;

final class UnreadCounterRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (UnreadCounterRecord::query()->exists()) {
            return;
        }

        UnreadCounterRecord::factory()->count(2)->create();
    }
}
