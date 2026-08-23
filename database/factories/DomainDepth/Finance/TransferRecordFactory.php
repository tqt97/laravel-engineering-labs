<?php
namespace Database\Factories\DomainDepth\Finance;
use App\Models\DomainDepth\Finance\TransferRecord;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
final class TransferRecordFactory extends Factory
{
    protected $model = TransferRecord::class;
    public function definition(): array {
        $key = 'finance-demo-'.$this->faker->unique()->numberBetween(1000, 9999);
        return [
            'correlation_id' => (string) Str::uuid(), 'business_key' => $key,
            'command_key' => $key.':command', 'status' => 'accepted',
            'amount_minor' => 100000, 'version' => 1,
            'snapshot' => ['source' => 'factory'],
        ];
    }
}
