<?php

namespace Tests\Feature\Levels\Level3;

use App\Labs\Level3\TamperEvidentAuditLab;
use Tests\TestCase;

final class TamperEvidentAuditLabTest extends TestCase
{
    public function test_lab_exposes_invariant_and_safe_evidence(): void
    {
        $lab = app(TamperEvidentAuditLab::class);
        $this->assertSame('tamper-evident-audit', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
