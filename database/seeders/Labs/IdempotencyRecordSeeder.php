<?php

namespace Database\Seeders\Labs;

use App\Models\Labs\IdempotencyRecord;
use Illuminate\Database\Seeder;

final class IdempotencyRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (IdempotencyRecord::query()->exists()) {
            return;
        }

        IdempotencyRecord::factory()->count(2)->create();
    }
}
