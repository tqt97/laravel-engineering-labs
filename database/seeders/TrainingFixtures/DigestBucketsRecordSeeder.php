<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\DigestBucketsRecord;
use Illuminate\Database\Seeder;

final class DigestBucketsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (DigestBucketsRecord::query()->exists()) {
            return;
        }

        DigestBucketsRecord::factory()->count(2)->create();
    }
}
