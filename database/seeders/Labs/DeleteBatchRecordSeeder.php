<?php

namespace Database\Seeders\Labs;

use App\Models\Labs\DeleteBatchRecord;
use Illuminate\Database\Seeder;

final class DeleteBatchRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (DeleteBatchRecord::query()->exists()) {
            return;
        }

        DeleteBatchRecord::factory()->count(2)->create();
    }
}
