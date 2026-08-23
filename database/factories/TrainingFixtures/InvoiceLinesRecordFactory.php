<?php
namespace Database\Factories\TrainingFixtures;
use App\Models\TrainingFixtures\InvoiceLinesRecord; use Illuminate\Database\Eloquent\Factories\Factory;
/** @extends Factory<InvoiceLinesRecord> */ final class InvoiceLinesRecordFactory extends Factory { protected $model=InvoiceLinesRecord::class; public function definition(): array { return [
            'invoice_id' => 1,
            'description' => fake()->word(),
            'quantity' => 2,
            'unit_price_minor' => 125000,
            'line_total_minor' => 2,
        ]; } }
