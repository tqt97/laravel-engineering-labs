<?php

namespace Tests\Unit\Labs\ShippingFee;

use App\Labs\ShippingFee\ShippingFeeDesign;
use PHPUnit\Framework\TestCase;

final class ShippingFeeDesignTest extends TestCase
{
    public function test_phase_contract_and_invariant_are_explicit(): void
    {
        $design = new ShippingFeeDesign();
        $decision = $design->execute(['value' => 1000, 'actor_id' => 42]);
        $this->assertTrue($decision->allowed);
        $this->assertSame('selection-policy', $decision->reason);
        $this->assertNotSame('', $design->invariant());
    }
}
