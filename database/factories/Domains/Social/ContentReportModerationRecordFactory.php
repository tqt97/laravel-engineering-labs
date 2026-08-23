<?php

namespace Database\Factories\Domains\Social;

use App\Models\Fixtures\Domains\Social\ContentReportModerationRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

final class ContentReportModerationRecordFactory extends Factory
{
    protected $model = ContentReportModerationRecord::class;
    public function definition(): array
    {
        return ['business_key' => fake()->unique()->uuid(), 'state' => 'pending', 'version' => 1, 'context' => ['fixture' => true], 'effective_at' => now()];
    }
}
