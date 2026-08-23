<?php

namespace Database\Seeders;

use Database\Seeders\TrainingFixtures\WebhookDeliveriesRecordSeeder;
use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            WebhookDeliveriesRecordSeeder::class,
        ]);
    }
}
