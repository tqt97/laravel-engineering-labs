<?php

namespace Tests\Unit\Labs\ProductSearch;

use App\Labs\ProductSearch\ProductSearchDesign;
use PHPUnit\Framework\TestCase;

final class ProductSearchDesignTest extends TestCase
{
    public function test_phase_contract_and_invariant_are_explicit(): void
    {
        $design = new ProductSearchDesign();
        $result = $design->execute(['value' => 1000, 'query' => 'laravel']);
        $this->assertSame('query-baseline', $result['phase']);
        $this->assertNotSame('', $design->invariant());
    }
}
