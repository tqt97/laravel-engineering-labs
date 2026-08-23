<?php

namespace Tests\Unit\Labs\ProductSearch;

use App\Labs\ProductSearch\ProductSearchDesign;
use PHPUnit\Framework\TestCase;

final class ProductSearchDesignTest extends TestCase
{
    public function test_phase_contract_and_invariant_are_explicit(): void
    {
        $design = new ProductSearchDesign();
        $decision = $design->execute(['value' => 1000, 'actor_id' => 42]);
        $this->assertTrue($decision->allowed);
        $this->assertSame('pagination-indexing', $decision->reason);
        $this->assertNotSame('', $design->invariant());
    }
}
