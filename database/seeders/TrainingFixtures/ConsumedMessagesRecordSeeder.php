<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\ConsumedMessagesRecord;
use Illuminate\Database\Seeder;

final class ConsumedMessagesRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (ConsumedMessagesRecord::query()->exists()) {
            return;
        }

        ConsumedMessagesRecord::factory()->count(2)->create();
    }
}
