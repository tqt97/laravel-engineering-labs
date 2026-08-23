<?php

namespace Tests\Feature\Domains\Ecommerce;

use App\Labs\Domains\Ecommerce\ProductVariantStockLab;
use Tests\TestCase;

final class ProductVariantStockLabTest extends TestCase
{
    public function test_safe_mode_exposes_invariant_evidence(): void
    {
        $lab = app(ProductVariantStockLab::class);
        $this->assertSame('product-variant-stock', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
