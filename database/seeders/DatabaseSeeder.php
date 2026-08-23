<?php

namespace Database\Seeders;

use Database\Seeders\TrainingFixtures\SlugArticlesRecordSeeder;
use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            SlugArticlesRecordSeeder::class,
        ]);
    }
}
