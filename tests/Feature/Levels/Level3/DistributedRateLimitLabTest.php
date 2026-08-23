<?php

namespace Tests\Feature\Levels\Level3;

use App\Labs\Level3\DistributedRateLimitLab;
use Tests\TestCase;

final class DistributedRateLimitLabTest extends TestCase
{
    public function test_lab_exposes_invariant_and_safe_evidence(): void
    {
        $lab = app(DistributedRateLimitLab::class);
        $this->assertSame('distributed-rate-limit', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
