<?php

namespace Tests\Feature\Domains\Ecommerce;

use App\Labs\Domains\Ecommerce\ProductPriceHistoryLab;
use Tests\TestCase;

final class ProductPriceHistoryLabTest extends TestCase
{
    public function test_safe_mode_exposes_invariant_evidence(): void
    {
        $lab = app(ProductPriceHistoryLab::class);
        $this->assertSame('product-price-history', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
