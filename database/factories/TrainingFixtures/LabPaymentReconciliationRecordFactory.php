<?php
namespace Database\Factories\TrainingFixtures;
use App\Models\TrainingFixtures\LabPaymentReconciliationRecord; use Illuminate\Database\Eloquent\Factories\Factory;
/** @extends Factory<LabPaymentReconciliationRecord> */ final class LabPaymentReconciliationRecordFactory extends Factory { protected $model=LabPaymentReconciliationRecord::class; public function definition(): array { return [
            'business_key' => fake()->unique()->uuid(),
            'status' => 'pending',
            'version' => 0,
            'payload' => ['sample' => true],
            'expires_at' => null,
        ]; } }
