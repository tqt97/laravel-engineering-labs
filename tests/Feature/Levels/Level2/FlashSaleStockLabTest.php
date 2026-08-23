<?php

namespace Tests\Feature\Levels\Level2;

use App\Labs\Level2\FlashSaleStockLab;
use Tests\TestCase;

final class FlashSaleStockLabTest extends TestCase
{
    public function test_lab_exposes_invariant_and_safe_evidence(): void
    {
        $lab = app(FlashSaleStockLab::class);
        $this->assertSame('flash-sale-stock', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
