<?php

namespace Tests\Feature\Levels\Level4;

use App\Labs\Level4\TenantShardingLab;
use Tests\TestCase;

final class TenantShardingLabTest extends TestCase
{
    public function test_lab_exposes_invariant_and_safe_evidence(): void
    {
        $lab = app(TenantShardingLab::class);
        $this->assertSame('tenant-sharding', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
