<?php
namespace Database\Factories\TrainingFixtures;
use App\Models\TrainingFixtures\LabInventoryTransferRecord; use Illuminate\Database\Eloquent\Factories\Factory;
/** @extends Factory<LabInventoryTransferRecord> */ final class LabInventoryTransferRecordFactory extends Factory { protected $model=LabInventoryTransferRecord::class; public function definition(): array { return [
            'business_key' => fake()->unique()->uuid(),
            'status' => 'pending',
            'version' => 0,
            'payload' => ['sample' => true],
            'expires_at' => null,
        ]; } }
