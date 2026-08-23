<?php

namespace Database\Factories\Domains\Education;

use App\Models\Fixtures\Domains\Education\AssignmentDeadlineRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

final class AssignmentDeadlineRecordFactory extends Factory
{
    protected $model = AssignmentDeadlineRecord::class;
    public function definition(): array
    {
        return ['business_key' => fake()->unique()->uuid(), 'state' => 'pending', 'version' => 1, 'context' => ['fixture' => true], 'effective_at' => now()];
    }
}
