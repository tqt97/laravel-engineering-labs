<?php
namespace Database\Factories\TrainingFixtures;
use App\Models\TrainingFixtures\LabAsyncSearchIndexRecord; use Illuminate\Database\Eloquent\Factories\Factory;
/** @extends Factory<LabAsyncSearchIndexRecord> */ final class LabAsyncSearchIndexRecordFactory extends Factory { protected $model=LabAsyncSearchIndexRecord::class; public function definition(): array { return [
            'business_key' => fake()->unique()->uuid(),
            'status' => 'pending',
            'version' => 0,
            'payload' => ['sample' => true],
            'expires_at' => null,
        ]; } }
