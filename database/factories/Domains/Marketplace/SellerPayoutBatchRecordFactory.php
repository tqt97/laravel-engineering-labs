<?php

namespace Database\Factories\Domains\Marketplace;

use App\Models\Fixtures\Domains\Marketplace\SellerPayoutBatchRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

final class SellerPayoutBatchRecordFactory extends Factory
{
    protected $model = SellerPayoutBatchRecord::class;
    public function definition(): array
    {
        return ['business_key' => fake()->unique()->uuid(), 'state' => 'pending', 'version' => 1, 'context' => ['fixture' => true], 'effective_at' => now()];
    }
}
