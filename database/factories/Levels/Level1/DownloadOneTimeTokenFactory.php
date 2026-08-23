<?php

namespace Database\Factories\Levels\Level1;

use App\Models\Fixtures\Levels\Level1\DownloadOneTimeTokenFixture;
use Illuminate\Database\Eloquent\Factories\Factory;

final class DownloadOneTimeTokenFactory extends Factory
{
    protected $model = DownloadOneTimeTokenFixture::class;
    public function definition(): array
    {
        return [
            'subject_key' => 'demo-' . fake()->unique()->numerify('####'),
            'token_hash' => 'demo-' . fake()->unique()->numerify('####'),
            'expires_at' => now(),
            'consumed_at' => now(),
        ];
    }
}
