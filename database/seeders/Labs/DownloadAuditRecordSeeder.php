<?php

namespace Database\Seeders\Labs;

use App\Models\Labs\DownloadAuditRecord;
use Illuminate\Database\Seeder;

final class DownloadAuditRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (DownloadAuditRecord::query()->exists()) {
            return;
        }

        DownloadAuditRecord::factory()->count(2)->create();
    }
}
