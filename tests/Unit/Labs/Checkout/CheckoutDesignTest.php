<?php

namespace Tests\Unit\Labs\Checkout;

use App\Labs\Checkout\CheckoutDesign;
use PHPUnit\Framework\TestCase;

final class CheckoutDesignTest extends TestCase
{
    public function test_phase_contract_and_invariant_are_explicit(): void
    {
        $design = new CheckoutDesign();
        $decision = $design->execute(['value' => 1000, 'actor_id' => 42]);
        $this->assertTrue($decision->allowed);
        $this->assertSame('transaction-boundary', $decision->reason);
        $this->assertNotSame('', $design->invariant());
    }
}
