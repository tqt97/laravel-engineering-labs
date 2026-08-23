<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\LabWebhookInboxRecord;
use Illuminate\Database\Seeder;

final class LabWebhookInboxRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (LabWebhookInboxRecord::query()->exists()) {
            return;
        }

        LabWebhookInboxRecord::factory()->count(2)->create();
    }
}
