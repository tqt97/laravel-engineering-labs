<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\InvoicesRecord;
use Illuminate\Database\Seeder;

final class InvoicesRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (InvoicesRecord::query()->exists()) {
            return;
        }

        InvoicesRecord::factory()->count(2)->create();
    }
}
