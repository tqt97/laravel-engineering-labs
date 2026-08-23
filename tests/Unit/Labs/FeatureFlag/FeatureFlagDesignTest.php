<?php

namespace Tests\Unit\Labs\FeatureFlag;

use App\Labs\FeatureFlag\FeatureFlagDesign;
use PHPUnit\Framework\TestCase;

final class FeatureFlagDesignTest extends TestCase
{
    public function test_phase_contract_and_invariant_are_explicit(): void
    {
        $design = new FeatureFlagDesign();
        $decision = $design->execute(['value' => 1000, 'actor_id' => 42]);
        $this->assertTrue($decision->allowed);
        $this->assertSame('percentage-rollout', $decision->reason);
        $this->assertNotSame('', $design->invariant());
    }
}
