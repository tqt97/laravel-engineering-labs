<?php

namespace Database\Factories\Domains\Media;

use App\Models\Fixtures\Domains\Media\VideoProcessingPipelineRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

final class VideoProcessingPipelineRecordFactory extends Factory
{
    protected $model = VideoProcessingPipelineRecord::class;
    public function definition(): array
    {
        return ['business_key' => fake()->unique()->uuid(), 'state' => 'pending', 'version' => 1, 'context' => ['fixture' => true], 'effective_at' => now()];
    }
}
