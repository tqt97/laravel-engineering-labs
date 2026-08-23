<?php

namespace Tests\Unit\Labs\Promotion;

use App\Labs\Promotion\PromotionDesign;
use PHPUnit\Framework\TestCase;

final class PromotionDesignTest extends TestCase
{
    public function test_phase_contract_and_invariant_are_explicit(): void
    {
        $design = new PromotionDesign();
        $result = $design->execute(['value' => 1000, 'query' => 'laravel']);
        $this->assertSame('discount-strategy', $result['phase']);
        $this->assertNotSame('', $design->invariant());
    }
}
