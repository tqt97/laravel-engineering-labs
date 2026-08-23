<?php

namespace Database\Seeders\Labs;

use App\Models\Labs\CartRecord;
use Illuminate\Database\Seeder;

final class CartRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (CartRecord::query()->exists()) {
            return;
        }

        CartRecord::factory()->count(2)->create();
    }
}
