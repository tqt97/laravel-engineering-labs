<?php

namespace Tests\Feature\Domains\Marketplace;

use App\Labs\Domains\Marketplace\SellerProductApprovalLab;
use Tests\TestCase;

final class SellerProductApprovalLabTest extends TestCase
{
    public function test_safe_mode_exposes_invariant_evidence(): void
    {
        $lab = app(SellerProductApprovalLab::class);
        $this->assertSame('seller-product-approval', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
