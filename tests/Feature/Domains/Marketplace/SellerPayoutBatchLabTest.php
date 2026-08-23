<?php

namespace Tests\Feature\Domains\Marketplace;

use App\Labs\Domains\Marketplace\SellerPayoutBatchLab;
use Tests\TestCase;

final class SellerPayoutBatchLabTest extends TestCase
{
    public function test_safe_mode_exposes_invariant_evidence(): void
    {
        $lab = app(SellerPayoutBatchLab::class);
        $this->assertSame('seller-payout-batch', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
