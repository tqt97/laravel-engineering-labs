<?php

namespace Database\Seeders\Labs;

use App\Models\Labs\LoginSecurityEventRecord;
use Illuminate\Database\Seeder;

final class LoginSecurityEventRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (LoginSecurityEventRecord::query()->exists()) {
            return;
        }

        LoginSecurityEventRecord::factory()->count(2)->create();
    }
}
