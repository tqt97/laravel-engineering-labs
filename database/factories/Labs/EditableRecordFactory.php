<?php

namespace Database\Factories\Labs;

use App\Models\Labs\EditableRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<EditableRecord> */
final class EditableRecordFactory extends Factory
{
    protected $model = EditableRecord::class;

    public function definition(): array
    {
        return [
            'record_key' => fake()->unique()->uuid(),
            'content' => 'Nội dung demo',
            'version' => 1,
            'updated_by' => 1,
        ];
    }
}
