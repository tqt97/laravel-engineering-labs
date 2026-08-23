<?php

namespace Database\Seeders\Labs;

use App\Models\Labs\ImportRowRecord;
use Illuminate\Database\Seeder;

final class ImportRowRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (ImportRowRecord::query()->exists()) {
            return;
        }

        ImportRowRecord::factory()->count(2)->create();
    }
}
