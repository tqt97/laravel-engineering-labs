<?php

namespace Database\Seeders\Labs;

use App\Models\Labs\FailureIdempotencyReceiptRecord;
use Illuminate\Database\Seeder;

final class FailureIdempotencyReceiptRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (FailureIdempotencyReceiptRecord::query()->exists()) {
            return;
        }

        FailureIdempotencyReceiptRecord::factory()->count(2)->create();
    }
}
