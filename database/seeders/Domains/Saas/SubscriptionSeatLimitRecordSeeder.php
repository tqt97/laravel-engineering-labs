<?php

namespace Database\Seeders\Domains\Saas;

use App\Models\Fixtures\Domains\Saas\SubscriptionSeatLimitRecord;
use Illuminate\Database\Seeder;

final class SubscriptionSeatLimitRecordSeeder extends Seeder
{
    public function run(): void { SubscriptionSeatLimitRecord::factory()->count(3)->create(); }
}
