<?php

namespace Database\Seeders\Labs;

use App\Models\Labs\SearchOutboxRecord;
use Illuminate\Database\Seeder;

final class SearchOutboxRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (SearchOutboxRecord::query()->exists()) {
            return;
        }

        SearchOutboxRecord::factory()->count(2)->create();
    }
}
