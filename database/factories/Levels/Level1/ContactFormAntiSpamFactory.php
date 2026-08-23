<?php

namespace Database\Factories\Levels\Level1;

use App\Models\Fixtures\Levels\Level1\ContactFormAntiSpamFixture;
use Illuminate\Database\Eloquent\Factories\Factory;

final class ContactFormAntiSpamFactory extends Factory
{
    protected $model = ContactFormAntiSpamFixture::class;
    public function definition(): array
    {
        return [
            'business_key' => 'demo-' . fake()->unique()->numerify('####'),
            'status' => 'demo-' . fake()->unique()->numerify('####'),
            'version' => 1,
            'payload' => [],
        ];
    }
}
