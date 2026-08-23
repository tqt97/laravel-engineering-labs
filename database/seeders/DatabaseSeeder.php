<?php

namespace Database\Seeders;

use Database\Seeders\TrainingFixtures\WebhookInboxRecordSeeder;
use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            WebhookInboxRecordSeeder::class,
        ]);
    }
}
