<?php

namespace Tests\Feature\Domains\Saas;

use App\Labs\Domains\Saas\UsageMeteringLab;
use Tests\TestCase;

final class UsageMeteringLabTest extends TestCase
{
    public function test_safe_mode_exposes_invariant_evidence(): void
    {
        $lab = app(UsageMeteringLab::class);
        $this->assertSame('usage-metering', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
