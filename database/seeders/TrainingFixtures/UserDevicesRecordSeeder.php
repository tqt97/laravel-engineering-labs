<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\UserDevicesRecord;
use Illuminate\Database\Seeder;

final class UserDevicesRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (UserDevicesRecord::query()->exists()) {
            return;
        }

        UserDevicesRecord::factory()->count(2)->create();
    }
}
