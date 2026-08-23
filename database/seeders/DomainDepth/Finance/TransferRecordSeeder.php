<?php
namespace Database\Seeders\DomainDepth\Finance;
use App\Models\DomainDepth\Finance\TransferRecord;
use Illuminate\Database\Seeder;
final class TransferRecordSeeder extends Seeder
{
    public function run(): void { TransferRecord::factory()->count(2)->create(); }
}
