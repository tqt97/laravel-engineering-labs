<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\UserImportRowsRecord;
use Illuminate\Database\Seeder;

final class UserImportRowsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (UserImportRowsRecord::query()->exists()) {
            return;
        }

        UserImportRowsRecord::factory()->count(2)->create();
    }
}
