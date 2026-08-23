<?php

namespace Database\Factories\Domains\Saas;

use App\Models\Fixtures\Domains\Saas\TenantInvitationRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

final class TenantInvitationRecordFactory extends Factory
{
    protected $model = TenantInvitationRecord::class;
    public function definition(): array
    {
        return ['business_key' => fake()->unique()->uuid(), 'state' => 'pending', 'version' => 1, 'context' => ['fixture' => true], 'effective_at' => now()];
    }
}
