<?php

namespace Database\Factories\Levels\Level2;

use App\Models\Fixtures\Levels\Level2\EventSeatReservationFixture;
use Illuminate\Database\Eloquent\Factories\Factory;

final class EventSeatReservationFactory extends Factory
{
    protected $model = EventSeatReservationFixture::class;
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
