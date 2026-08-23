<?php

namespace Database\Seeders\Domains\Media;

use App\Models\Fixtures\Domains\Media\MediaEntitlementRecord;
use Illuminate\Database\Seeder;

final class MediaEntitlementRecordSeeder extends Seeder
{
    public function run(): void { MediaEntitlementRecord::factory()->count(3)->create(); }
}
