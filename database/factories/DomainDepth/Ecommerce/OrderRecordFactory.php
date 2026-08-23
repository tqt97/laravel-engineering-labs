<?php
namespace Database\Factories\DomainDepth\Ecommerce;
use App\Models\DomainDepth\Ecommerce\OrderRecord;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
final class OrderRecordFactory extends Factory
{
    protected $model = OrderRecord::class;
    public function definition(): array {
        $key = 'ecommerce-demo-'.$this->faker->unique()->numberBetween(1000, 9999);
        return [
            'correlation_id' => (string) Str::uuid(), 'business_key' => $key,
            'command_key' => $key.':command', 'status' => 'accepted',
            'amount_minor' => 100000, 'version' => 1,
            'snapshot' => ['source' => 'factory'],
        ];
    }
}
