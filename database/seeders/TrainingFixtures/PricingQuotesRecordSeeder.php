<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\PricingQuotesRecord;
use Illuminate\Database\Seeder;

final class PricingQuotesRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (PricingQuotesRecord::query()->exists()) {
            return;
        }

        PricingQuotesRecord::factory()->count(2)->create();
    }
}
