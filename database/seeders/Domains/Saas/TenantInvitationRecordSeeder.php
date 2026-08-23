<?php

namespace Database\Seeders\Domains\Saas;

use App\Models\Fixtures\Domains\Saas\TenantInvitationRecord;
use Illuminate\Database\Seeder;

final class TenantInvitationRecordSeeder extends Seeder
{
    public function run(): void { TenantInvitationRecord::factory()->count(3)->create(); }
}
