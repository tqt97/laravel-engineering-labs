<?php
namespace Database\Factories\DomainDepth\Marketplace;
use App\Models\DomainDepth\Marketplace\MarketplaceOrderRecord;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
final class MarketplaceOrderRecordFactory extends Factory
{
    protected $model = MarketplaceOrderRecord::class;
    public function definition(): array {
        $key = 'marketplace-demo-'.$this->faker->unique()->numberBetween(1000, 9999);
        return [
            'correlation_id' => (string) Str::uuid(), 'business_key' => $key,
            'command_key' => $key.':command', 'status' => 'accepted',
            'amount_minor' => 100000, 'version' => 1,
            'snapshot' => ['source' => 'factory'],
        ];
    }
}
