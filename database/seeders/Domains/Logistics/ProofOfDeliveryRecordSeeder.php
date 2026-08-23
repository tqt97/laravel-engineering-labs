<?php

namespace Database\Seeders\Domains\Logistics;

use App\Models\Fixtures\Domains\Logistics\ProofOfDeliveryRecord;
use Illuminate\Database\Seeder;

final class ProofOfDeliveryRecordSeeder extends Seeder
{
    public function run(): void { ProofOfDeliveryRecord::factory()->count(3)->create(); }
}
