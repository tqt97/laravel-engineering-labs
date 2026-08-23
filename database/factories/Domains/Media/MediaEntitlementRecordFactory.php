<?php

namespace Database\Factories\Domains\Media;

use App\Models\Fixtures\Domains\Media\MediaEntitlementRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

final class MediaEntitlementRecordFactory extends Factory
{
    protected $model = MediaEntitlementRecord::class;
    public function definition(): array
    {
        return ['business_key' => fake()->unique()->uuid(), 'state' => 'pending', 'version' => 1, 'context' => ['fixture' => true], 'effective_at' => now()];
    }
}
