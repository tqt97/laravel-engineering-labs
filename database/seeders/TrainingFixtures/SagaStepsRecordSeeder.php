<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\SagaStepsRecord;
use Illuminate\Database\Seeder;

final class SagaStepsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (SagaStepsRecord::query()->exists()) {
            return;
        }

        SagaStepsRecord::factory()->count(2)->create();
    }
}
