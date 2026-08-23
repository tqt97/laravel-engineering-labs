<?php

namespace Database\Seeders\Levels\Level2;

use App\Models\Fixtures\Levels\Level2\CreditNoteFixture;
use Illuminate\Database\Seeder;

final class CreditNoteSeeder extends Seeder
{
    public function run(): void { CreditNoteFixture::factory()->count(3)->create(); }
}
