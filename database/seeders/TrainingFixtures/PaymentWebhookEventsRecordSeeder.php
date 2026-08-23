<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\PaymentWebhookEventsRecord;
use Illuminate\Database\Seeder;

final class PaymentWebhookEventsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (PaymentWebhookEventsRecord::query()->exists()) {
            return;
        }

        PaymentWebhookEventsRecord::factory()->count(2)->create();
    }
}
