<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\CartItemsRecord;
use Illuminate\Database\Seeder;

final class CartItemsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (CartItemsRecord::query()->exists()) {
            return;
        }

        CartItemsRecord::factory()->count(2)->create();
    }
}
