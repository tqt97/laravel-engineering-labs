<?php

namespace Database\Factories\Levels\Level3;

use App\Models\Fixtures\Levels\Level3\EventSchemaVersioningFixture;
use Illuminate\Database\Eloquent\Factories\Factory;

final class EventSchemaVersioningFactory extends Factory
{
    protected $model = EventSchemaVersioningFixture::class;
    public function definition(): array
    {
        return [
            'provider' => 'demo-' . fake()->unique()->numerify('####'),
            'event_id' => 'demo-' . fake()->unique()->numerify('####'),
            'event_version' => 1,
            'payload' => [],
        ];
    }
}
