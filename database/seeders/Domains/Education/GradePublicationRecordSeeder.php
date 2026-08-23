<?php

namespace Database\Seeders\Domains\Education;

use App\Models\Fixtures\Domains\Education\GradePublicationRecord;
use Illuminate\Database\Seeder;

final class GradePublicationRecordSeeder extends Seeder
{
    public function run(): void { GradePublicationRecord::factory()->count(3)->create(); }
}
