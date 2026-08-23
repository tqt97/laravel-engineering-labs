<?php

namespace Tests\Feature\Domains\Logistics;

use App\Labs\Domains\Logistics\ProofOfDeliveryLab;
use Tests\TestCase;

final class ProofOfDeliveryLabTest extends TestCase
{
    public function test_safe_mode_exposes_invariant_evidence(): void
    {
        $lab = app(ProofOfDeliveryLab::class);
        $this->assertSame('proof-of-delivery', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
