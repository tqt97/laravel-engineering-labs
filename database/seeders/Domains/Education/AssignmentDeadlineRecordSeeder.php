<?php

namespace Database\Seeders\Domains\Education;

use App\Models\Fixtures\Domains\Education\AssignmentDeadlineRecord;
use Illuminate\Database\Seeder;

final class AssignmentDeadlineRecordSeeder extends Seeder
{
    public function run(): void { AssignmentDeadlineRecord::factory()->count(3)->create(); }
}
