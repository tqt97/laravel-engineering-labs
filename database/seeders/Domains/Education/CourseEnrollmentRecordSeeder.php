<?php

namespace Database\Seeders\Domains\Education;

use App\Models\Fixtures\Domains\Education\CourseEnrollmentRecord;
use Illuminate\Database\Seeder;

final class CourseEnrollmentRecordSeeder extends Seeder
{
    public function run(): void { CourseEnrollmentRecord::factory()->count(3)->create(); }
}
