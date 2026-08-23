<?php
namespace Database\Factories\DomainDepth\Realtime;
use App\Models\DomainDepth\Realtime\MessageRecord;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
final class MessageRecordFactory extends Factory
{
    protected $model = MessageRecord::class;
    public function definition(): array {
        $key = 'realtime-demo-'.$this->faker->unique()->numberBetween(1000, 9999);
        return [
            'correlation_id' => (string) Str::uuid(), 'business_key' => $key,
            'command_key' => $key.':command', 'status' => 'accepted',
            'amount_minor' => 100000, 'version' => 1,
            'snapshot' => ['source' => 'factory'],
        ];
    }
}
