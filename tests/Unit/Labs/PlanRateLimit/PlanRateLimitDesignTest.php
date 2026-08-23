<?php

namespace Tests\Unit\Labs\PlanRateLimit;

use App\Labs\PlanRateLimit\PlanRateLimitDesign;
use PHPUnit\Framework\TestCase;

final class PlanRateLimitDesignTest extends TestCase
{
    public function test_phase_contract_and_invariant_are_explicit(): void
    {
        $design = new PlanRateLimitDesign();
        $result = $design->execute(['value' => 1000, 'query' => 'laravel']);
        $this->assertSame('limiter-strategy', $result['phase']);
        $this->assertNotSame('', $design->invariant());
    }
}
