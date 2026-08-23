<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\BlobReferencesRecord;
use Illuminate\Database\Seeder;

final class BlobReferencesRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (BlobReferencesRecord::query()->exists()) {
            return;
        }

        BlobReferencesRecord::factory()->count(2)->create();
    }
}
