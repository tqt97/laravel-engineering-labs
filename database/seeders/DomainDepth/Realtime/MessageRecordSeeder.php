<?php
namespace Database\Seeders\DomainDepth\Realtime;
use App\Models\DomainDepth\Realtime\MessageRecord;
use Illuminate\Database\Seeder;
final class MessageRecordSeeder extends Seeder
{
    public function run(): void { MessageRecord::factory()->count(2)->create(); }
}
