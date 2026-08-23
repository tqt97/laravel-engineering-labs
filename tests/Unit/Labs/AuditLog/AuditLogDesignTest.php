<?php

namespace Tests\Unit\Labs\AuditLog;

use App\Labs\AuditLog\AuditLogDesign;
use PHPUnit\Framework\TestCase;

final class AuditLogDesignTest extends TestCase
{
    public function test_phase_contract_and_invariant_are_explicit(): void
    {
        $design = new AuditLogDesign();
        $result = $design->execute(['value' => 1000, 'query' => 'laravel']);
        $this->assertSame('service-decorator', $result['phase']);
        $this->assertNotSame('', $design->invariant());
    }
}
