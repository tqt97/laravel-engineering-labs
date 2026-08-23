<?php

namespace Database\Seeders\Domains\Saas;

use App\Models\Fixtures\Domains\Saas\UsageMeteringRecord;
use Illuminate\Database\Seeder;

final class UsageMeteringRecordSeeder extends Seeder
{
    public function run(): void { UsageMeteringRecord::factory()->count(3)->create(); }
}
