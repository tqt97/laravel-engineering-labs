<?php

namespace Database\Seeders\Domains\Saas;

use App\Models\Fixtures\Domains\Saas\PlanChangeProrationRecord;
use Illuminate\Database\Seeder;

final class PlanChangeProrationRecordSeeder extends Seeder
{
    public function run(): void { PlanChangeProrationRecord::factory()->count(3)->create(); }
}
