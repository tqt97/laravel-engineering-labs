<?php

namespace Database\Seeders\Labs;

use App\Models\Labs\UploadChunkRecord;
use Illuminate\Database\Seeder;

final class UploadChunkRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (UploadChunkRecord::query()->exists()) {
            return;
        }

        UploadChunkRecord::factory()->count(2)->create();
    }
}
