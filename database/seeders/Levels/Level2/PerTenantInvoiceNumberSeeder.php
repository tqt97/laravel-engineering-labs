<?php

namespace Database\Seeders\Levels\Level2;

use App\Models\Fixtures\Levels\Level2\PerTenantInvoiceNumberFixture;
use Illuminate\Database\Seeder;

final class PerTenantInvoiceNumberSeeder extends Seeder
{
    public function run(): void { PerTenantInvoiceNumberFixture::factory()->count(3)->create(); }
}
