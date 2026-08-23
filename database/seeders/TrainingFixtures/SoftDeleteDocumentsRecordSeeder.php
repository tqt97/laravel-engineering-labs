<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\SoftDeleteDocumentsRecord;
use Illuminate\Database\Seeder;

final class SoftDeleteDocumentsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (SoftDeleteDocumentsRecord::query()->exists()) {
            return;
        }

        SoftDeleteDocumentsRecord::factory()->count(2)->create();
    }
}
