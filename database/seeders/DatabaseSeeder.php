<?php

namespace Database\Seeders;

use Database\Seeders\TrainingFixtures\ApprovalRequestsRecordSeeder;
use Database\Seeders\TrainingFixtures\ApprovalStepsRecordSeeder;
use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            ApprovalRequestsRecordSeeder::class,
            ApprovalStepsRecordSeeder::class,
        ]);
    }
}
