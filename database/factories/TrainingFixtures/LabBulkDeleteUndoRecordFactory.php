<?php
namespace Database\Factories\TrainingFixtures;
use App\Models\TrainingFixtures\LabBulkDeleteUndoRecord; use Illuminate\Database\Eloquent\Factories\Factory;
/** @extends Factory<LabBulkDeleteUndoRecord> */ final class LabBulkDeleteUndoRecordFactory extends Factory { protected $model=LabBulkDeleteUndoRecord::class; public function definition(): array { return [
            'business_key' => fake()->unique()->uuid(),
            'status' => 'pending',
            'version' => 0,
            'payload' => ['sample' => true],
            'expires_at' => null,
        ]; } }
