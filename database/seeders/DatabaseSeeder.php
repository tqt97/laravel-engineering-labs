<?php

namespace Database\Seeders;

use Database\Seeders\TrainingFixtures\PaymentsRecordSeeder;
use Database\Seeders\TrainingFixtures\PaymentWebhookEventsRecordSeeder;
use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            PaymentsRecordSeeder::class,
            PaymentWebhookEventsRecordSeeder::class,
        ]);
    }
}
