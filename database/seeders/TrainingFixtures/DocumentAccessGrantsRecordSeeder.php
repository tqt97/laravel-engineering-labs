<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\DocumentAccessGrantsRecord;
use Illuminate\Database\Seeder;

final class DocumentAccessGrantsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (DocumentAccessGrantsRecord::query()->exists()) {
            return;
        }

        DocumentAccessGrantsRecord::factory()->count(2)->create();
    }
}
