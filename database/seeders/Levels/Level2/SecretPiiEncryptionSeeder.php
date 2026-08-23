<?php

namespace Database\Seeders\Levels\Level2;

use App\Models\Fixtures\Levels\Level2\SecretPiiEncryptionFixture;
use Illuminate\Database\Seeder;

final class SecretPiiEncryptionSeeder extends Seeder
{
    public function run(): void { SecretPiiEncryptionFixture::factory()->count(3)->create(); }
}
