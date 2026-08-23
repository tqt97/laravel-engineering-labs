<?php

namespace Tests\Unit\Labs\ShippingFee;

use App\Labs\ShippingFee\ShippingFeeDesign;
use PHPUnit\Framework\TestCase;

final class ShippingFeeDesignTest extends TestCase
{
    public function test_phase_contract_and_invariant_are_explicit(): void
    {
        $design = new ShippingFeeDesign();
        $result = $design->execute(['value' => 1000, 'query' => 'laravel']);
        $this->assertSame('provider-strategy', $result['phase']);
        $this->assertNotSame('', $design->invariant());
    }
}
