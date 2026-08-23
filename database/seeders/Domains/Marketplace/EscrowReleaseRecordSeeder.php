<?php

namespace Database\Seeders\Domains\Marketplace;

use App\Models\Fixtures\Domains\Marketplace\EscrowReleaseRecord;
use Illuminate\Database\Seeder;

final class EscrowReleaseRecordSeeder extends Seeder
{
    public function run(): void { EscrowReleaseRecord::factory()->count(3)->create(); }
}
