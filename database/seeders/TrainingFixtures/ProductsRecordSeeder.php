<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\ProductsRecord;
use Illuminate\Database\Seeder;

final class ProductsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (ProductsRecord::query()->exists()) {
            return;
        }

        ProductsRecord::factory()->count(2)->create();
    }
}
