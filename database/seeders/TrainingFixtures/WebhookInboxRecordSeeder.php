<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\WebhookInboxRecord;
use Illuminate\Database\Seeder;

final class WebhookInboxRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (WebhookInboxRecord::query()->exists()) {
            return;
        }

        WebhookInboxRecord::factory()->count(2)->create();
    }
}
