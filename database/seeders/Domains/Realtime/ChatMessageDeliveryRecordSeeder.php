<?php

namespace Database\Seeders\Domains\Realtime;

use App\Models\Fixtures\Domains\Realtime\ChatMessageDeliveryRecord;
use Illuminate\Database\Seeder;

final class ChatMessageDeliveryRecordSeeder extends Seeder
{
    public function run(): void { ChatMessageDeliveryRecord::factory()->count(3)->create(); }
}
