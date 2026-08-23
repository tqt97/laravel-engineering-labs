<?php

namespace Database\Seeders\Labs;

use App\Models\Labs\CacheVersionRecord;
use Illuminate\Database\Seeder;

final class CacheVersionRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (CacheVersionRecord::query()->exists()) {
            return;
        }

        CacheVersionRecord::factory()->count(2)->create();
    }
}
