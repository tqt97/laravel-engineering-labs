<?php
namespace Database\Seeders\DomainDepth\Marketplace;
use App\Models\DomainDepth\Marketplace\MarketplaceOrderRecord;
use Illuminate\Database\Seeder;
final class MarketplaceOrderRecordSeeder extends Seeder
{
    public function run(): void { MarketplaceOrderRecord::factory()->count(2)->create(); }
}
