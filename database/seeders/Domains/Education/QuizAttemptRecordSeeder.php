<?php

namespace Database\Seeders\Domains\Education;

use App\Models\Fixtures\Domains\Education\QuizAttemptRecord;
use Illuminate\Database\Seeder;

final class QuizAttemptRecordSeeder extends Seeder
{
    public function run(): void { QuizAttemptRecord::factory()->count(3)->create(); }
}
