<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\PlansRecord;
use Illuminate\Database\Seeder;

final class PlansRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (PlansRecord::query()->exists()) {
            return;
        }

        PlansRecord::factory()->count(2)->create();
    }
}
