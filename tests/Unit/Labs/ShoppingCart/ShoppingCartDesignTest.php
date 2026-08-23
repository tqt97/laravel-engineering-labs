<?php

namespace Tests\Unit\Labs\ShoppingCart;

use App\Labs\ShoppingCart\ShoppingCartDesign;
use PHPUnit\Framework\TestCase;

final class ShoppingCartDesignTest extends TestCase
{
    public function test_phase_contract_and_invariant_are_explicit(): void
    {
        $design = new ShoppingCartDesign();
        $decision = $design->execute(['value' => 1000, 'actor_id' => 42]);
        $this->assertTrue($decision->allowed);
        $this->assertSame('pricing-rules', $decision->reason);
        $this->assertNotSame('', $design->invariant());
    }
}
