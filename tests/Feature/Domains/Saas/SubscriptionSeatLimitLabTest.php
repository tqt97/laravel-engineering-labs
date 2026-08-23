<?php

namespace Tests\Feature\Domains\Saas;

use App\Labs\Domains\Saas\SubscriptionSeatLimitLab;
use Tests\TestCase;

final class SubscriptionSeatLimitLabTest extends TestCase
{
    public function test_safe_mode_exposes_invariant_evidence(): void
    {
        $lab = app(SubscriptionSeatLimitLab::class);
        $this->assertSame('subscription-seat-limit', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
