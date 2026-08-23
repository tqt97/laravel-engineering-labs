<?php

namespace Tests\Unit\Labs\AuditLog;

use App\Labs\AuditLog\AuditLogDesign;
use PHPUnit\Framework\TestCase;

final class AuditLogDesignTest extends TestCase
{
    public function test_phase_contract_and_invariant_are_explicit(): void
    {
        $design = new AuditLogDesign();
        $decision = $design->execute(['value' => 1000, 'actor_id' => 42]);
        $this->assertTrue($decision->allowed);
        $this->assertSame('correlation-context', $decision->reason);
        $this->assertNotSame('', $design->invariant());
    }
}
