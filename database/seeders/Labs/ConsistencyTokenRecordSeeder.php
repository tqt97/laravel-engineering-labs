<?php

namespace Database\Seeders\Labs;

use App\Models\Labs\ConsistencyTokenRecord;
use Illuminate\Database\Seeder;

final class ConsistencyTokenRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (ConsistencyTokenRecord::query()->exists()) {
            return;
        }

        ConsistencyTokenRecord::factory()->count(2)->create();
    }
}
