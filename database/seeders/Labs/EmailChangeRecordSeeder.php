<?php

namespace Database\Seeders\Labs;

use App\Models\Labs\EmailChangeRecord;
use Illuminate\Database\Seeder;

final class EmailChangeRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (EmailChangeRecord::query()->exists()) {
            return;
        }

        EmailChangeRecord::factory()->count(2)->create();
    }
}
