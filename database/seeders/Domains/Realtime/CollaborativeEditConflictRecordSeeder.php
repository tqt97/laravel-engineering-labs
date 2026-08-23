<?php

namespace Database\Seeders\Domains\Realtime;

use App\Models\Fixtures\Domains\Realtime\CollaborativeEditConflictRecord;
use Illuminate\Database\Seeder;

final class CollaborativeEditConflictRecordSeeder extends Seeder
{
    public function run(): void { CollaborativeEditConflictRecord::factory()->count(3)->create(); }
}
