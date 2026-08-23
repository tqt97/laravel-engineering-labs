<?php

namespace Database\Factories\Levels\Level2;

use App\Models\Fixtures\Levels\Level2\PerTenantInvoiceNumberFixture;
use Illuminate\Database\Eloquent\Factories\Factory;

final class PerTenantInvoiceNumberFactory extends Factory
{
    protected $model = PerTenantInvoiceNumberFixture::class;
    public function definition(): array
    {
        return [
            'tenant_key' => 'demo-' . fake()->unique()->numerify('####'),
            'routing_key' => 'demo-' . fake()->unique()->numerify('####'),
            'status' => 'demo-' . fake()->unique()->numerify('####'),
            'version' => 1,
        ];
    }
}
