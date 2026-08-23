<?php

namespace Database\Factories\Levels\Level4;

use App\Models\Fixtures\Levels\Level4\EventDrivenReservationFixture;
use Illuminate\Database\Eloquent\Factories\Factory;

final class EventDrivenReservationFactory extends Factory
{
    protected $model = EventDrivenReservationFixture::class;
    public function definition(): array
    {
        return [
            'resource_key' => 'demo-' . fake()->unique()->numerify('####'),
            'quantity' => 1,
            'status' => 'demo-' . fake()->unique()->numerify('####'),
            'expires_at' => now(),
        ];
    }
}
