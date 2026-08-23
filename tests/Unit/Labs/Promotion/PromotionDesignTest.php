<?php

namespace Tests\Unit\Labs\Promotion;

use App\Labs\Promotion\PromotionDesign;
use PHPUnit\Framework\TestCase;

final class PromotionDesignTest extends TestCase
{
    public function test_phase_contract_and_invariant_are_explicit(): void
    {
        $design = new PromotionDesign();
        $decision = $design->execute(['value' => 1000, 'actor_id' => 42]);
        $this->assertTrue($decision->allowed);
        $this->assertSame('promotion-chain', $decision->reason);
        $this->assertNotSame('', $design->invariant());
    }
}
