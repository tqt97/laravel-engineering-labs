<?php

namespace Tests\Unit\Labs\Checkout;

use App\Labs\Checkout\CheckoutDesign;
use PHPUnit\Framework\TestCase;

final class CheckoutDesignTest extends TestCase
{
    public function test_phase_contract_and_invariant_are_explicit(): void
    {
        $design = new CheckoutDesign();
        $result = $design->execute(['value' => 1000, 'query' => 'laravel']);
        $this->assertSame('application-service', $result['phase']);
        $this->assertNotSame('', $design->invariant());
    }
}
