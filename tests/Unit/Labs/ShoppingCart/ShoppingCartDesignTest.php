<?php

namespace Tests\Unit\Labs\ShoppingCart;

use App\Labs\ShoppingCart\ShoppingCartDesign;
use PHPUnit\Framework\TestCase;

final class ShoppingCartDesignTest extends TestCase
{
    public function test_phase_contract_and_invariant_are_explicit(): void
    {
        $design = new ShoppingCartDesign();
        $result = $design->execute(['value' => 1000, 'query' => 'laravel']);
        $this->assertSame('cart-baseline', $result['phase']);
        $this->assertNotSame('', $design->invariant());
    }
}
