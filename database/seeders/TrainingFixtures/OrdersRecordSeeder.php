<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\OrdersRecord;
use Illuminate\Database\Seeder;

final class OrdersRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (OrdersRecord::query()->exists()) {
            return;
        }

        OrdersRecord::factory()->count(2)->create();
    }
}
