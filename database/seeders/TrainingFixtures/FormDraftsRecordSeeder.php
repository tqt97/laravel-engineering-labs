<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\FormDraftsRecord;
use Illuminate\Database\Seeder;

final class FormDraftsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (FormDraftsRecord::query()->exists()) {
            return;
        }

        FormDraftsRecord::factory()->count(2)->create();
    }
}
