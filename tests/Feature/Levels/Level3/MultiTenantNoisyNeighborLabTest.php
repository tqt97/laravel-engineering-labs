<?php

namespace Tests\Feature\Levels\Level3;

use App\Labs\Level3\MultiTenantNoisyNeighborLab;
use Tests\TestCase;

final class MultiTenantNoisyNeighborLabTest extends TestCase
{
    public function test_lab_exposes_invariant_and_safe_evidence(): void
    {
        $lab = app(MultiTenantNoisyNeighborLab::class);
        $this->assertSame('multi-tenant-noisy-neighbor', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
