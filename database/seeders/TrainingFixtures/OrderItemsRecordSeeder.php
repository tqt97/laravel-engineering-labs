<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\OrderItemsRecord;
use Illuminate\Database\Seeder;

final class OrderItemsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (OrderItemsRecord::query()->exists()) {
            return;
        }

        OrderItemsRecord::factory()->count(2)->create();
    }
}
