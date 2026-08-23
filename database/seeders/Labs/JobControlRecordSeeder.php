<?php

namespace Database\Seeders\Labs;

use App\Models\Labs\JobControlRecord;
use Illuminate\Database\Seeder;

final class JobControlRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (JobControlRecord::query()->exists()) {
            return;
        }

        JobControlRecord::factory()->count(2)->create();
    }
}
