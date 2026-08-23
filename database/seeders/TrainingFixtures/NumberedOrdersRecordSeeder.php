<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\NumberedOrdersRecord;
use Illuminate\Database\Seeder;

final class NumberedOrdersRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (NumberedOrdersRecord::query()->exists()) {
            return;
        }

        NumberedOrdersRecord::factory()->count(2)->create();
    }
}
