<?php

namespace Database\Seeders\Labs;

use App\Models\Labs\EmailDeliveryRecord;
use Illuminate\Database\Seeder;

final class EmailDeliveryRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (EmailDeliveryRecord::query()->exists()) {
            return;
        }

        EmailDeliveryRecord::factory()->count(2)->create();
    }
}
