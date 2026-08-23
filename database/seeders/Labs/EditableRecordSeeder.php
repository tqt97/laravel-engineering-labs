<?php

namespace Database\Seeders\Labs;

use App\Models\Labs\EditableRecord;
use Illuminate\Database\Seeder;

final class EditableRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (EditableRecord::query()->exists()) {
            return;
        }

        EditableRecord::factory()->count(2)->create();
    }
}
