<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\OrderSagasRecord;
use Illuminate\Database\Seeder;

final class OrderSagasRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (OrderSagasRecord::query()->exists()) {
            return;
        }

        OrderSagasRecord::factory()->count(2)->create();
    }
}
