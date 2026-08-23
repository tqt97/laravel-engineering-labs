<?php
namespace Database\Factories\TrainingFixtures;
use App\Models\TrainingFixtures\LabUnreadCountersRecord; use Illuminate\Database\Eloquent\Factories\Factory;
/** @extends Factory<LabUnreadCountersRecord> */ final class LabUnreadCountersRecordFactory extends Factory { protected $model=LabUnreadCountersRecord::class; public function definition(): array { return [
            'user_id' => 1,
            'stream_key' => fake()->unique()->uuid(),
            'unread_count' => 0,
            'source_version' => 0,
            'reconciled_at' => null,
        ]; } }
