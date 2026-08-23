<?php

namespace Database\Seeders\Domains\Social;

use App\Models\Fixtures\Domains\Social\FollowRelationshipRecord;
use Illuminate\Database\Seeder;

final class FollowRelationshipRecordSeeder extends Seeder
{
    public function run(): void { FollowRelationshipRecord::factory()->count(3)->create(); }
}
