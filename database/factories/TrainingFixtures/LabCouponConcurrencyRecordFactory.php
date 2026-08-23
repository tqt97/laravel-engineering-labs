<?php
namespace Database\Factories\TrainingFixtures;
use App\Models\TrainingFixtures\LabCouponConcurrencyRecord; use Illuminate\Database\Eloquent\Factories\Factory;
/** @extends Factory<LabCouponConcurrencyRecord> */ final class LabCouponConcurrencyRecordFactory extends Factory { protected $model=LabCouponConcurrencyRecord::class; public function definition(): array { return [
            'business_key' => fake()->unique()->uuid(),
            'status' => 'pending',
            'version' => 0,
            'payload' => ['sample' => true],
            'expires_at' => null,
        ]; } }
