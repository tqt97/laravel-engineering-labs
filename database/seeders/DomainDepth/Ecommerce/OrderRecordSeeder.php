<?php
namespace Database\Seeders\DomainDepth\Ecommerce;
use App\Models\DomainDepth\Ecommerce\OrderRecord;
use Illuminate\Database\Seeder;
final class OrderRecordSeeder extends Seeder
{
    public function run(): void { OrderRecord::factory()->count(2)->create(); }
}
