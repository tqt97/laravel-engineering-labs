<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\CartsRecord;
use Illuminate\Database\Seeder;

final class CartsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (CartsRecord::query()->exists()) {
            return;
        }

        CartsRecord::factory()->count(2)->create();
    }
}
