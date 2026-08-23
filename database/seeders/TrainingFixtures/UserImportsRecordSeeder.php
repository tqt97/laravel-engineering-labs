<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\UserImportsRecord;
use Illuminate\Database\Seeder;

final class UserImportsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (UserImportsRecord::query()->exists()) {
            return;
        }

        UserImportsRecord::factory()->count(2)->create();
    }
}
