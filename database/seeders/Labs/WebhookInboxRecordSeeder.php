<?php

namespace Database\Seeders\Labs;

use App\Models\Labs\WebhookInboxRecord;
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
