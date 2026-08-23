<?php

namespace Database\Seeders\Levels\Level1;

use App\Models\Fixtures\Levels\Level1\ContactFormAntiSpamFixture;
use Illuminate\Database\Seeder;

final class ContactFormAntiSpamSeeder extends Seeder
{
    public function run(): void { ContactFormAntiSpamFixture::factory()->count(3)->create(); }
}
