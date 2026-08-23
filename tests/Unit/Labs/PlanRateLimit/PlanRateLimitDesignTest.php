<?php

namespace Tests\Unit\Labs\PlanRateLimit;

use App\Labs\PlanRateLimit\PlanRateLimitDesign;
use PHPUnit\Framework\TestCase;

final class PlanRateLimitDesignTest extends TestCase
{
    public function test_phase_contract_and_invariant_are_explicit(): void
    {
        $design = new PlanRateLimitDesign();
        $decision = $design->execute(['value' => 1000, 'actor_id' => 42]);
        $this->assertTrue($decision->allowed);
        $this->assertSame('distributed-limit', $decision->reason);
        $this->assertNotSame('', $design->invariant());
    }
}
