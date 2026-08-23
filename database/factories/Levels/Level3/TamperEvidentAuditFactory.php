<?php

namespace Database\Factories\Levels\Level3;

use App\Models\Fixtures\Levels\Level3\TamperEvidentAuditFixture;
use Illuminate\Database\Eloquent\Factories\Factory;

final class TamperEvidentAuditFactory extends Factory
{
    protected $model = TamperEvidentAuditFixture::class;
    public function definition(): array
    {
        return [
            'actor_key' => 'demo-' . fake()->unique()->numerify('####'),
            'action' => 'demo-' . fake()->unique()->numerify('####'),
            'record_hash' => 'demo-' . fake()->unique()->numerify('####'),
            'previous_hash' => 'demo-' . fake()->unique()->numerify('####'),
        ];
    }
}
