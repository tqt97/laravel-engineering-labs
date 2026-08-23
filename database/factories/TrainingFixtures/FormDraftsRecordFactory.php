<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\FormDraftsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<FormDraftsRecord> */
final class FormDraftsRecordFactory extends Factory
{
    protected $model = FormDraftsRecord::class;

    public function definition(): array
    {
        return [
            'user_id' => 1,
            'form_key' => fake()->unique()->uuid(),
            'version' => 1,
            'payload' => ['sample' => true],
        ];
    }
}
