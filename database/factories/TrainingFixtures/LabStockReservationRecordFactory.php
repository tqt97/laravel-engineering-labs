<?php
namespace Database\Factories\TrainingFixtures;
use App\Models\TrainingFixtures\LabStockReservationRecord; use Illuminate\Database\Eloquent\Factories\Factory;
/** @extends Factory<LabStockReservationRecord> */ final class LabStockReservationRecordFactory extends Factory { protected $model=LabStockReservationRecord::class; public function definition(): array { return [
            'business_key' => fake()->unique()->uuid(),
            'status' => 'pending',
            'version' => 0,
            'payload' => ['sample' => true],
            'expires_at' => null,
        ]; } }
