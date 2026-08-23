<?php

namespace Tests\Feature\Domains\Ecommerce;

use App\Labs\Domains\Ecommerce\OrderSplitFulfillmentLab;
use Tests\TestCase;

final class OrderSplitFulfillmentLabTest extends TestCase
{
    public function test_safe_mode_exposes_invariant_evidence(): void
    {
        $lab = app(OrderSplitFulfillmentLab::class);
        $this->assertSame('order-split-fulfillment', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
