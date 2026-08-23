<?php

namespace Database\Seeders;

use Database\Seeders\TrainingFixtures\MediaAssetsRecordSeeder;
use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            MediaAssetsRecordSeeder::class,
        ]);
    }
}
