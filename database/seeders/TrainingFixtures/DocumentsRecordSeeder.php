<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\DocumentsRecord;
use Illuminate\Database\Seeder;

final class DocumentsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (DocumentsRecord::query()->exists()) {
            return;
        }

        DocumentsRecord::factory()->count(2)->create();
    }
}
