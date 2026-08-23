<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\WebhookDeliveriesRecord;
use Illuminate\Database\Seeder;

final class WebhookDeliveriesRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (WebhookDeliveriesRecord::query()->exists()) {
            return;
        }

        WebhookDeliveriesRecord::factory()->count(2)->create();
    }
}
