<?php

namespace Tests\Unit\Labs\ApiRetry;

use App\Labs\ApiRetry\ApiRetryDesign;
use PHPUnit\Framework\TestCase;

final class ApiRetryDesignTest extends TestCase
{
    public function test_phase_contract_and_invariant_are_explicit(): void
    {
        $design = new ApiRetryDesign();
        $decision = $design->execute(['value' => 1000, 'actor_id' => 42]);
        $this->assertTrue($decision->allowed);
        $this->assertSame('circuit-breaker', $decision->reason);
        $this->assertNotSame('', $design->invariant());
    }
}
